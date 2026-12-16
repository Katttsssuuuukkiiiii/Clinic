<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        foreach ($this->objectStatements() as $statement) {
            DB::unprepared($statement);
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        foreach ([
            'DROP TRIGGER IF EXISTS trg_payments_after_insert_paid',
            'DROP TRIGGER IF EXISTS trg_payments_before_insert',
            'DROP TRIGGER IF EXISTS trg_appointments_before_status_update',
            'DROP TRIGGER IF EXISTS trg_appointments_before_update',
            'DROP TRIGGER IF EXISTS trg_appointments_before_insert',
            'DROP PROCEDURE IF EXISTS sp_create_appointment',
            'DROP PROCEDURE IF EXISTS sp_update_appointment_status',
            'DROP PROCEDURE IF EXISTS sp_get_patient_appointments',
            'DROP PROCEDURE IF EXISTS sp_daily_clinic_report',
            'DROP FUNCTION IF EXISTS fn_appointment_payment_total',
            'DROP FUNCTION IF EXISTS fn_appointment_outstanding_balance',
            'DROP FUNCTION IF EXISTS fn_patient_appointment_count',
            'DROP FUNCTION IF EXISTS fn_doctor_daily_appointment_count',
        ] as $statement) {
            DB::unprepared($statement);
        }
    }

    private function objectStatements(): array
    {
        $this->dropObjects();

        return [
            <<<'SQL'
CREATE PROCEDURE sp_create_appointment(
    IN p_user_id BIGINT,
    IN p_doctor_id BIGINT,
    IN p_room_id BIGINT,
    IN p_appointment_date DATE,
    IN p_appointment_time VARCHAR(8),
    IN p_reason VARCHAR(255)
)
BEGIN
    DECLARE v_room_status VARCHAR(20);

    IF NOT EXISTS (SELECT 1 FROM users WHERE user_ID = p_user_id)
       OR NOT EXISTS (SELECT 1 FROM doctors WHERE doctor_ID = p_doctor_id)
       OR NOT EXISTS (SELECT 1 FROM rooms WHERE room_ID = p_room_id) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Invalid appointment reference';
    END IF;

    SELECT status INTO v_room_status FROM rooms WHERE room_ID = p_room_id;
    IF v_room_status <> 'Available' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'That room is not currently available';
    END IF;

    IF EXISTS (
        SELECT 1
        FROM appointments
        WHERE appointment_date = p_appointment_date
          AND status IN ('Pending', 'Approved')
          AND (doctor_ID = p_doctor_id OR room_ID = p_room_id)
          AND CAST(appointment_time AS TIME) < ADDTIME(CAST(p_appointment_time AS TIME), '01:00:00')
          AND ADDTIME(CAST(appointment_time AS TIME), '01:00:00') > CAST(p_appointment_time AS TIME)
    ) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'This doctor or room is already booked during this time slot';
    END IF;

    INSERT INTO appointments (
        user_ID, doctor_ID, room_ID, appointment_date, appointment_time, reason, status, created_at, updated_at
    ) VALUES (
        p_user_id, p_doctor_id, p_room_id, p_appointment_date,
        p_appointment_time, p_reason, 'Pending', NOW(), NOW()
    );
END
SQL,
            <<<'SQL'
CREATE PROCEDURE sp_update_appointment_status(
    IN p_appointment_id BIGINT,
    IN p_status VARCHAR(20)
)
BEGIN
    DECLARE v_current_status VARCHAR(20);

    IF p_status NOT IN ('Pending', 'Approved', 'Completed', 'Cancelled') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Invalid appointment status';
    END IF;

    SELECT status INTO v_current_status
    FROM appointments
    WHERE appointment_ID = p_appointment_id;

    IF v_current_status IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Appointment not found';
    END IF;

    IF v_current_status = 'Completed' AND p_status <> 'Completed' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'A completed appointment cannot be changed';
    END IF;

    UPDATE appointments
    SET status = p_status, updated_at = NOW()
    WHERE appointment_ID = p_appointment_id;
END
SQL,
            <<<'SQL'
CREATE PROCEDURE sp_get_patient_appointments(IN p_user_id BIGINT)
BEGIN
    SELECT
        a.appointment_ID,
        a.appointment_date,
        a.appointment_time,
        a.reason,
        a.status,
        d.firstName AS doctor_firstName,
        d.lastName AS doctor_lastName,
        d.specialization,
        r.room_number,
        r.room_type,
        fn_appointment_payment_total(a.appointment_ID) AS payment_total,
        fn_appointment_outstanding_balance(a.appointment_ID) AS outstanding_balance
    FROM appointments a
    JOIN doctors d ON d.doctor_ID = a.doctor_ID
    JOIN rooms r ON r.room_ID = a.room_ID
    WHERE a.user_ID = p_user_id
    ORDER BY a.appointment_date DESC, a.appointment_time DESC;
END
SQL,
            <<<'SQL'
CREATE PROCEDURE sp_daily_clinic_report(IN p_report_date DATE)
BEGIN
    SELECT
        COUNT(*) AS total_appointments,
        SUM(status = 'Pending') AS pending_count,
        SUM(status = 'Approved') AS approved_count,
        SUM(status = 'Completed') AS completed_count,
        SUM(status = 'Cancelled') AS cancelled_count
    FROM appointments
    WHERE appointment_date = p_report_date;

    SELECT
        d.doctor_ID,
        d.firstName,
        d.lastName,
        d.specialization,
        fn_doctor_daily_appointment_count(d.doctor_ID, p_report_date) AS appointment_count
    FROM doctors d
    WHERE fn_doctor_daily_appointment_count(d.doctor_ID, p_report_date) > 0
    ORDER BY appointment_count DESC, d.lastName, d.firstName;
END
SQL,
            <<<'SQL'
CREATE FUNCTION fn_appointment_payment_total(p_appointment_id BIGINT)
RETURNS DECIMAL(12,2)
DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE v_total DECIMAL(12,2);
    SELECT COALESCE(SUM(amount), 0)
    INTO v_total
    FROM payments
    WHERE appointment_ID = p_appointment_id
      AND payment_status IN ('Paid', 'Partial');
    RETURN v_total;
END
SQL,
            <<<'SQL'
CREATE FUNCTION fn_appointment_outstanding_balance(p_appointment_id BIGINT)
RETURNS DECIMAL(12,2)
DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE v_fee DECIMAL(10,2);
    SELECT d.consultation_fee
    INTO v_fee
    FROM appointments a
    JOIN doctors d ON d.doctor_ID = a.doctor_ID
    WHERE a.appointment_ID = p_appointment_id;
    RETURN GREATEST(COALESCE(v_fee, 0) - fn_appointment_payment_total(p_appointment_id), 0);
END
SQL,
            <<<'SQL'
CREATE FUNCTION fn_patient_appointment_count(p_user_id BIGINT)
RETURNS INT
DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE v_count INT;
    SELECT COUNT(*) INTO v_count
    FROM appointments
    WHERE user_ID = p_user_id;
    RETURN v_count;
END
SQL,
            <<<'SQL'
CREATE FUNCTION fn_doctor_daily_appointment_count(p_doctor_id BIGINT, p_appointment_date DATE)
RETURNS INT
DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE v_count INT;
    SELECT COUNT(*) INTO v_count
    FROM appointments
    WHERE doctor_ID = p_doctor_id
      AND appointment_date = p_appointment_date
      AND status <> 'Cancelled';
    RETURN v_count;
END
SQL,
            <<<'SQL'
CREATE TRIGGER trg_appointments_before_insert
BEFORE INSERT ON appointments
FOR EACH ROW
BEGIN
    DECLARE v_room_status VARCHAR(20);
    SELECT status INTO v_room_status FROM rooms WHERE room_ID = NEW.room_ID;
    IF v_room_status <> 'Available' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'That room is not currently available';
    END IF;
    IF EXISTS (
        SELECT 1 FROM appointments
        WHERE appointment_date = NEW.appointment_date
          AND status IN ('Pending', 'Approved')
          AND (doctor_ID = NEW.doctor_ID OR room_ID = NEW.room_ID)
          AND CAST(appointment_time AS TIME) < ADDTIME(CAST(NEW.appointment_time AS TIME), '01:00:00')
          AND ADDTIME(CAST(appointment_time AS TIME), '01:00:00') > CAST(NEW.appointment_time AS TIME)
    ) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'This doctor or room is already booked during this time slot';
    END IF;
END
SQL,
            <<<'SQL'
CREATE TRIGGER trg_appointments_before_update
BEFORE UPDATE ON appointments
FOR EACH ROW
BEGIN
    DECLARE v_room_status VARCHAR(20);
    IF OLD.status IN ('Pending', 'Approved')
       AND NEW.status IN ('Pending', 'Approved')
       AND (OLD.doctor_ID <> NEW.doctor_ID
            OR OLD.room_ID <> NEW.room_ID
            OR OLD.appointment_date <> NEW.appointment_date
            OR OLD.appointment_time <> NEW.appointment_time) THEN
        SELECT status INTO v_room_status FROM rooms WHERE room_ID = NEW.room_ID;
        IF v_room_status <> 'Available' THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'That room is not currently available';
        END IF;
        IF EXISTS (
            SELECT 1 FROM appointments
            WHERE appointment_ID <> NEW.appointment_ID
              AND appointment_date = NEW.appointment_date
              AND status IN ('Pending', 'Approved')
              AND (doctor_ID = NEW.doctor_ID OR room_ID = NEW.room_ID)
              AND CAST(appointment_time AS TIME) < ADDTIME(CAST(NEW.appointment_time AS TIME), '01:00:00')
              AND ADDTIME(CAST(appointment_time AS TIME), '01:00:00') > CAST(NEW.appointment_time AS TIME)
        ) THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'This doctor or room is already booked during this time slot';
        END IF;
    END IF;
END
SQL,
            <<<'SQL'
CREATE TRIGGER trg_appointments_before_status_update
BEFORE UPDATE ON appointments
FOR EACH ROW
BEGIN
    IF OLD.status = 'Completed' AND NEW.status <> 'Completed' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'A completed appointment cannot be changed';
    END IF;
END
SQL,
            <<<'SQL'
CREATE TRIGGER trg_payments_before_insert
BEFORE INSERT ON payments
FOR EACH ROW
BEGIN
    IF NEW.amount < 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Payment amount cannot be negative';
    END IF;
END
SQL,
            <<<'SQL'
CREATE TRIGGER trg_payments_after_insert_paid
AFTER INSERT ON payments
FOR EACH ROW
BEGIN
    IF NEW.payment_status = 'Paid' THEN
        UPDATE appointments
        SET status = 'Approved', updated_at = NOW()
        WHERE appointment_ID = NEW.appointment_ID
          AND status = 'Pending';
    END IF;
END
SQL,
        ];
    }

    private function dropObjects(): void
    {
        foreach ([
            'DROP TRIGGER IF EXISTS trg_payments_after_insert_paid',
            'DROP TRIGGER IF EXISTS trg_payments_before_insert',
            'DROP TRIGGER IF EXISTS trg_appointments_before_status_update',
            'DROP TRIGGER IF EXISTS trg_appointments_before_update',
            'DROP TRIGGER IF EXISTS trg_appointments_before_insert',
            'DROP PROCEDURE IF EXISTS sp_create_appointment',
            'DROP PROCEDURE IF EXISTS sp_update_appointment_status',
            'DROP PROCEDURE IF EXISTS sp_get_patient_appointments',
            'DROP PROCEDURE IF EXISTS sp_daily_clinic_report',
            'DROP FUNCTION IF EXISTS fn_appointment_payment_total',
            'DROP FUNCTION IF EXISTS fn_appointment_outstanding_balance',
            'DROP FUNCTION IF EXISTS fn_patient_appointment_count',
            'DROP FUNCTION IF EXISTS fn_doctor_daily_appointment_count',
        ] as $statement) {
            DB::unprepared($statement);
        }
    }
};
