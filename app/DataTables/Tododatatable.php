<?php

namespace App\DataTables;

use App\Models\Todo;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class TodoDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     * This is called automatically when an AJAX request hits the index route.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))

            // Render a badge for the completed column
            ->editColumn('completed', function (Todo $todo) {
                return $todo->completed
                    ? '<span class="badge bg-success">Done</span>'
                    : '<span class="badge bg-warning text-dark">Pending</span>';
            })

            // Render action buttons (Edit / Delete)
            ->addColumn('action', function (Todo $todo) {
                return '
                    <button
                        class="btn btn-sm btn-primary btn-edit"
                        data-id="'   . $todo->id          . '"
                        data-title="'. e($todo->title)    . '"
                        data-desc="' . e($todo->description) . '"
                        data-done="' . (int) $todo->completed . '"
                    >Edit</button>

                    <button
                        class="btn btn-sm btn-danger btn-delete"
                        data-id="' . $todo->id . '"
                    >Delete</button>
                ';
            })

            ->rawColumns(['completed', 'action'])   // allow HTML in these columns
            ->setRowId('id');
    }

    /**
     * Get the query used as the DataTable data source.
     * Scoped to the authenticated user only.
     */
    public function query(Todo $model): QueryBuilder
    {
        return $model->newQuery()
            ->where('user_id', Auth::id())
            ->select(['id', 'title', 'description', 'completed', 'created_at']);
    }

    /**
     * Build the HTML DataTable (column definitions, buttons, AJAX config).
     * This is rendered once on page load via $dataTable->html().
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('todo-table')
            ->columns($this->getColumns())
            ->minifiedAjax()                        // AJAX hits the same route automatically
            ->orderBy(4, 'desc')                    // default sort: created_at DESC
            ->selectStyleSingle()
            ->buttons([
                Button::make('excel'),
                Button::make('csv'),
                Button::make('print'),
                Button::make('reset'),
                Button::make('reload'),
            ]);
    }

    /**
     * Column definitions shown in the table header.
     */
    protected function getColumns(): array
    {
        return [
            Column::make('id')->title('#')->width(50),
            Column::make('title')->title('Title'),
            Column::make('description')->title('Description'),
            Column::make('completed')->title('Status')->width(100),
            Column::make('created_at')->title('Created')->width(150),
            Column::computed('action')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->width(150)
                ->addClass('text-center'),
        ];
    }

    /**
     * Filename used when exporting (Excel / CSV).
     */
    protected function filename(): string
    {
        return 'Todos_' . date('YmdHis');
    }
}