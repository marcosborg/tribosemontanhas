@extends('layouts.admin')
@section('content')
<div class="content">
    @can('vehicle_expense_create')
        <div style="margin-bottom: 10px;" class="row">
            <div class="col-lg-12">
                <a class="btn btn-success" href="{{ route('admin.vehicle-expenses.create') }}">
                    {{ trans('global.add') }} {{ trans('cruds.vehicleExpense.title_singular') }}
                </a>
                <button class="btn btn-warning" data-toggle="modal" data-target="#csvImportModal">
                    {{ trans('global.app_csvImport') }}
                </button>
                <button class="btn btn-info" data-toggle="modal" data-target="#accountingImportModal">
                    Importar contabilidade
                </button>
                @include('csvImport.modal', ['model' => 'VehicleExpense', 'route' => 'admin.vehicle-expenses.parseCsvImport'])
            </div>
        </div>
    @endcan
    @can('vehicle_expense_create')
        <div class="modal fade" id="accountingImportModal" tabindex="-1" role="dialog" aria-labelledby="accountingImportModalLabel">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="accountingImportModalLabel">Importar despesas da contabilidade</h4>
                    </div>
                    <div class="modal-body">
                        <form class="form-horizontal" method="POST" action="{{ route('admin.vehicle-expenses.importAccounting') }}" enctype="multipart/form-data">
                            {{ csrf_field() }}

                            <div class="form-group{{ $errors->has('accounting_file') ? ' has-error' : '' }}">
                                <label for="accounting_file" class="col-md-4 control-label">Ficheiro</label>

                                <div class="col-md-6">
                                    <input id="accounting_file" type="file" class="form-control" name="accounting_file" accept=".csv,.txt,.xls,.xlsx" required>

                                    @if($errors->has('accounting_file'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('accounting_file') }}</strong>
                                        </span>
                                    @endif
                                    <span class="help-block">Colunas obrigatorias: Data, Descrição Banco, Valor, nt e Matrícula. Opcionais: IVA e Valor final.</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="col-md-8 col-md-offset-4">
                                    <button type="submit" class="btn btn-primary">
                                        Importar
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endcan
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    {{ trans('cruds.vehicleExpense.title_singular') }} {{ trans('global.list') }}
                </div>
                <div class="panel-body">
                    @if(session('vehicleExpenseImportReport'))
                        @php($vehicleExpenseImportReport = session('vehicleExpenseImportReport'))
                        <div class="alert alert-info">
                            <p>
                                <strong>Relatorio de importacao:</strong>
                                {{ $vehicleExpenseImportReport['imported'] ?? 0 }} despesas importadas,
                                {{ count($vehicleExpenseImportReport['failed'] ?? []) }} linhas falhadas.
                            </p>

                            @if(!empty($vehicleExpenseImportReport['failed']))
                                <div class="table-responsive" style="margin-top: 10px;">
                                    <table class="table table-bordered table-condensed">
                                        <thead>
                                            <tr>
                                                <th>Linha</th>
                                                <th>Matricula</th>
                                                <th>Tipo</th>
                                                <th>Valor</th>
                                                <th>Motivo</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($vehicleExpenseImportReport['failed'] as $failedRow)
                                                <tr>
                                                    <td>{{ $failedRow['line'] }}</td>
                                                    <td>{{ $failedRow['license_plate'] }}</td>
                                                    <td>{{ $failedRow['expense_type'] }}</td>
                                                    <td>{{ $failedRow['value'] }}</td>
                                                    <td>{{ $failedRow['reason'] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    @endif
                    <div class="alert alert-warning" style="margin-bottom: 15px;">
                        Despesas por pagar: <strong>{{ $unpaidCount ?? 0 }}</strong>
                    </div>
                    <div class="row" style="margin-bottom: 15px;">
                        <div class="col-md-3">
                            <label for="date_from_filter">Data inicial</label>
                            <input type="text" id="date_from_filter" class="form-control date" value="">
                        </div>
                        <div class="col-md-3">
                            <label for="date_to_filter">Data final</label>
                            <input type="text" id="date_to_filter" class="form-control date" value="">
                        </div>
                        <div class="col-md-3" style="padding-top: 25px;">
                            <button type="button" id="apply_date_range_filter" class="btn btn-primary">
                                Filtrar datas
                            </button>
                            <button type="button" id="reset_date_range_filter" class="btn btn-default">
                                Limpar filtros
                            </button>
                        </div>
                    </div>

                    <table class="table table-bordered table-striped table-hover ajaxTable datatable datatable-VehicleExpense">
                        <thead><tr><th width="10"></th><th>{{ trans('cruds.vehicleExpense.fields.id') }}</th><th>{{ trans('cruds.vehicleExpense.fields.vehicle_item') }}</th><th>{{ trans('cruds.vehicleExpense.fields.expense_type') }}</th><th>Pagar a</th><th>{{ trans('cruds.vehicleExpense.fields.date') }}</th><th>Estado</th><th>Pago em</th><th>{{ trans('cruds.vehicleExpense.fields.files') }}</th><th>Valor sem IVA (€)</th><th>IVA (%)</th><th>IVA calculado (€)</th><th>Valor final</th><th>Grupo</th><th>&nbsp;</th></tr><tr><td></td><td>
                                    <input aria-label="Filtrar ID" class="search" type="text" placeholder="{{ trans('global.search') }}">
                                </td><td>
                                    <select aria-label="Filtrar viatura" class="search">
                                        <option value>{{ trans('global.all') }}</option>
                                        @foreach($vehicle_items as $key => $item)
                                            <option value="{{ $item->license_plate }}">{{ $item->license_plate }}</option>
                                        @endforeach
                                    </select>
                                </td><td>
                                    <select aria-label="Filtrar rubrica" class="search" strict="true">
                                        <option value>{{ trans('global.all') }}</option>
                                        @foreach(App\Models\VehicleExpense::EXPENSE_TYPE_RADIO as $key => $item)
                                            <option value="{{ $key }}">{{ $item }}</option>
                                        @endforeach
                                    </select>
                                </td><td>
                                    <input aria-label="Filtrar pagar a" class="search" type="text" placeholder="{{ trans('global.search') }}">
                                </td><td><input aria-label="Filtrar data" class="search" type="text" placeholder="Procurar"></td><td>
                                    <select aria-label="Filtrar estado" class="search" strict="true">
                                        <option value>{{ trans('global.all') }}</option>
                                        <option value="1">Pago</option>
                                        <option value="0">Por pagar</option>
                                    </select>
                                </td><td><input aria-label="Filtrar data de pagamento" class="search" type="text" placeholder="Procurar"></td><td><input aria-label="Filtrar documentos" class="search" type="text" placeholder="Procurar"></td><td>
                                    <input aria-label="Filtrar valor" class="search" type="text" placeholder="{{ trans('global.search') }}">
                                </td><td>
                                    <input aria-label="Filtrar IVA" class="search" type="text" placeholder="{{ trans('global.search') }}">
                                </td><td><input aria-label="Filtrar IVA calculado" class="search" type="text" placeholder="Procurar"></td><td><input aria-label="Filtrar valor final" class="search" type="text" placeholder="Procurar"></td><td>
                                    <input aria-label="Filtrar grupo" class="search" type="text" placeholder="{{ trans('global.search') }}">
                                </td><td></td></tr></thead>
                    </table>
                    <div class="vehicle-expense-horizontal-control" hidden>
                        <label for="vehicle-expense-horizontal-position">Deslizar colunas</label>
                        <input id="vehicle-expense-horizontal-position" type="range" min="0" max="0" value="0" aria-label="Deslizar colunas da tabela">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
@parent
<style>
    .vehicle-expense-horizontal-control {
        position: sticky;
        bottom: 0;
        z-index: 10;
        padding: 8px 12px;
        background: #fff;
        border: 1px solid #ddd;
        box-shadow: 0 -2px 5px rgba(0, 0, 0, .08);
    }
    .vehicle-expense-horizontal-control label { font-size: 12px; margin-bottom: 4px; }
    .vehicle-expense-horizontal-control input { width: 100%; cursor: ew-resize; }
    .datatable-VehicleExpense tbody tr.is-clickable {
        cursor: pointer;
    }
</style>
<script>
    $(function () {
        let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)
        dtButtons = dtButtons.map(function (button) {
            if (button.extend !== 'csv') {
                return button;
            }

            button.action = function (e, dt) {
                e.preventDefault();

                const params = dt.ajax.params();
                params.export = 'csv';
                params.date_from = $('#date_from_filter').val();
                params.date_to = $('#date_to_filter').val();

                window.location = "{{ route('admin.vehicle-expenses.index') }}?" + $.param(params);
            };

            return button;
        });
        @can('vehicle_expense_delete')
        let deleteButtonTrans = '{{ trans('global.datatables.delete') }}';
        let deleteButton = {
            text: deleteButtonTrans,
            url: "{{ route('admin.vehicle-expenses.massDestroy') }}",
            className: 'btn-danger',
            action: function (e, dt, node, config) {
                var ids = $.map(dt.rows({ selected: true }).data(), function (entry) {
                    return entry.id
                });

                if (ids.length === 0) {
                    alert('{{ trans('global.datatables.zero_selected') }}')
                    return
                }

                if (confirm('{{ trans('global.areYouSure') }}')) {
                    $.ajax({
                        headers: {'x-csrf-token': _token},
                        method: 'POST',
                        url: config.url,
                        data: { ids: ids, _method: 'DELETE' }
                    }).done(function () { location.reload() })
                }
            }
        }
        dtButtons.push(deleteButton)
        @endcan

        const stateStorageKey = 'datatable-vehicle-expenses-v8';
        let savedState = null;

        try {
            savedState = JSON.parse(localStorage.getItem(stateStorageKey) || 'null');
        } catch (error) {
            localStorage.removeItem(stateStorageKey);
        }

        if (savedState) {
            $('#date_from_filter').val(savedState.date_from || '');
            $('#date_to_filter').val(savedState.date_to || '');
        }

        let dtOverrideGlobals = {
            buttons: dtButtons,
            processing: true,
            serverSide: true,
            retrieve: true,
            stateSave: true,
            stateSaveCallback: function (settings, data) {
                data.date_from = $('#date_from_filter').val();
                data.date_to = $('#date_to_filter').val();
                localStorage.setItem(stateStorageKey, JSON.stringify(data));
            },
            stateLoadCallback: function (settings) {
                return savedState;
            },
            aaSorting: [],
            ajax: {
                url: "{{ route('admin.vehicle-expenses.index') }}",
                data: function (d) {
                    d.date_from = $('#date_from_filter').val();
                    d.date_to = $('#date_to_filter').val();
                }
            },
            columns: [
                { data: 'placeholder', name: 'placeholder' },
                { data: 'id', name: 'id' },
                { data: 'vehicle_item_license_plate', name: 'vehicle_item.license_plate' },
                { data: 'expense_type', name: 'expense_type' },
                { data: 'pay_to', name: 'pay_to' },
                { data: 'date', name: 'date' },
                { data: 'paid_status', name: 'is_paid' },
                { data: 'paid_at', name: 'paid_at' },
                { data: 'files', name: 'files', sortable: false, searchable: true },
                { data: 'value', name: 'value' },
                { data: 'vat', name: 'vat' },
                { data: 'vat_amount', name: 'vat_amount', sortable: false, searchable: true },
                { data: 'final_value', name: 'final_value', sortable: false, searchable: true },
                { data: 'group_info', name: 'group_label' },
                { data: 'actions', name: '{{ trans('global.actions') }}' }
            ],
            createdRow: function (row, data) {
                @can('vehicle_expense_edit')
                $(row)
                    .addClass('is-clickable')
                    .attr('data-edit-url', "{{ route('admin.vehicle-expenses.edit', '__ID__') }}".replace('__ID__', data.id));
                @endcan
            },
            orderCellsTop: true,
            order: [[1, 'desc']],
            pageLength: 100,
            lengthMenu: [[10, 25, 50, 100, 10000], [10, 25, 50, 100, 10000]],
        };
        let table = $('.datatable-VehicleExpense').DataTable(dtOverrideGlobals);

        const horizontalControl = document.querySelector('.vehicle-expense-horizontal-control');
        const horizontalPosition = document.getElementById('vehicle-expense-horizontal-position');
        let scrollBody = null;
        function syncHorizontalControl() {
            const currentBody = $('.datatable-VehicleExpense').closest('.dataTables_wrapper').find('.dataTables_scrollBody')[0];
            if (!currentBody) return;
            if (scrollBody !== currentBody) {
                scrollBody = currentBody;
                scrollBody.addEventListener('scroll', syncHorizontalControl);
                if (window.ResizeObserver) {
                    const observer = new ResizeObserver(syncHorizontalControl);
                    observer.observe(scrollBody);
                    observer.observe(scrollBody.querySelector('table'));
                }
            }
            const maximum = Math.max(0, scrollBody.scrollWidth - scrollBody.clientWidth);
            horizontalControl.hidden = maximum <= 1;
            horizontalPosition.max = maximum;
            horizontalPosition.value = scrollBody.scrollLeft;
        }
        horizontalPosition.addEventListener('input', function () {
            if (scrollBody) scrollBody.scrollLeft = Number(this.value);
        });
        table.on('draw.dt column-sizing.dt column-visibility.dt', syncHorizontalControl);
        $(window).on('resize.vehicleExpenseHorizontalControl', syncHorizontalControl);
        syncHorizontalControl();

        const loadedState = table.state.loaded();
        if (loadedState && loadedState.columns) {
            $('.datatable-VehicleExpense thead tr:eq(1) .search').each(function () {
                const columnIndex = $(this).closest('th, td').index();
                let value = loadedState.columns[columnIndex] && loadedState.columns[columnIndex].search
                    ? loadedState.columns[columnIndex].search.search
                    : '';

                if ($(this).is('select')) {
                    value = value.replace(/^\^|\$$/g, '');
                }

                $(this).val(value);
            });
        }

        $('a[data-toggle="tab"]').on('shown.bs.tab click', function () {
            $($.fn.dataTable.tables(true)).DataTable().columns.adjust();
        });

        $('#apply_date_range_filter').on('click', function () {
            table.draw();
        });

        $('#reset_date_range_filter').on('click', function () {
            $('#date_from_filter').val('');
            $('#date_to_filter').val('');
            $('.datatable-VehicleExpense thead tr:eq(1) .search').val('');
            table.search('');
            table.columns().search('');
            table.draw();
        });

        $(document)
            .off('input.vehicleExpenseFilters change.vehicleExpenseFilters', '.datatable-VehicleExpense thead .search')
            .on('input.vehicleExpenseFilters change.vehicleExpenseFilters', '.datatable-VehicleExpense thead .search', function () {
                let value = this.value
                let index = $(this).closest('th, td').index()

                table
                    .column(index)
                    .search(value, false)
                    .draw()
            });

        $('.datatable-VehicleExpense tbody').on('click', 'tr.is-clickable', function (event) {
            if ($(event.target).closest('a, button, form, input, select, label, textarea').length) {
                return;
            }

            const editUrl = $(this).attr('data-edit-url');
            if (editUrl) {
                window.location = editUrl;
            }
        });
    });
</script>
@endsection
