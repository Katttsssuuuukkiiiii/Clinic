<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

abstract class ClinicResourceController extends Controller
{
    abstract protected function slug(): string;

    abstract protected function title(): string;

    abstract protected function modelClass(): string;

    abstract protected function rules(?Model $item = null): array;

    abstract protected function fields(?Model $item = null): array;

    abstract protected function columns(): array;

    protected function relations(): array
    {
        return [];
    }

    protected function query(): Builder
    {
        $model = $this->modelClass();

        return $model::with($this->relations())->latest();
    }

    public function index(): View
    {
        $items = $this->query()->paginate(12);
        $columns = $this->columns();
        $rows = $items->getCollection()->map(function (Model $item) use ($columns) {
            return [
                'id' => $item->getKey(),
                'cells' => array_map(fn (array $column) => ($column['value'])($item), $columns),
            ];
        });

        return view('admin.manage.index', [
            'title' => $this->title(),
            'slug' => $this->slug(),
            'items' => $items,
            'rows' => $rows,
            'columns' => $columns,
        ]);
    }

    public function create(): View
    {
        return $this->form();
    }

    public function show(int $id): View
    {
        $item = $this->query()->findOrFail($id);
        $details = array_map(fn (array $column) => [
            'label' => $column['label'],
            'value' => ($column['value'])($item),
        ], $this->columns());

        return view('admin.manage.show', [
            'title' => $this->title(),
            'slug' => $this->slug(),
            'item' => $item,
            'details' => $details,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $model = $this->modelClass();
        $model::create($request->validate($this->rules()));

        return redirect()->route('admin.'.$this->slug().'.index')
            ->with('success', $this->title().' created successfully.');
    }

    public function edit(int $id): View
    {
        $item = $this->query()->findOrFail($id);

        return $this->form($item);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = $this->query()->findOrFail($id);
        $item->update($request->validate($this->rules($item)));

        return redirect()->route('admin.'.$this->slug().'.index')
            ->with('success', $this->title().' updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->query()->findOrFail($id)->delete();

        return redirect()->route('admin.'.$this->slug().'.index')
            ->with('success', $this->title().' deleted successfully.');
    }

    private function form(?Model $item = null): View
    {
        return view('admin.manage.form', [
            'title' => $this->title(),
            'slug' => $this->slug(),
            'item' => $item,
            'fields' => $this->fields($item),
        ]);
    }
}
