<div class="tab-pane {{ $menus_tab }}" id="pills-menus" role="tabpanel" aria-labelledby="pills-menus-tab" tabindex="0">
    <div class="row">
        <div class="main-content container-fluid">
            <section class="section">
                <form action="{{ route('admin-roles.store-menus', [$locale]) }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="{{ $role->id }}" />
                    <div class="row">
                        <div class="col-md-5 border p-3">
                            <table id="available_menus" class="text-nowrap select-menu" width="100%">
                                <thead>
                                    <tr>
                                        <th>
                                            <h5 class="mb-3">{{ __('admin.available_menus') }} : {{ count($available_menus) }}</h5>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($available_menus as $menu)
                                    <tr>
                                        <td>
                                            <input type="checkbox" id="available_menus_{{ $menu->id }}" name="available_menus[{{ $menu->id }}]" value="{{ $menu->id }}" class="form-check-input available_menus">
                                            <label class="form-check-label" for="available_menus_{{ $menu->id }}">{{ get_menu_name($menu) }}</label>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-2 text-center">
                            <br /><br /><br /><br />
                            <button type="submit" name="action" class="btn btn-success" id="btn-add-menus" value="add" style="width: 100px;">
                                {{ __('app.add') }}
                                <i class="ti ti-square-arrow-right fs-4"></i>
                            </button>
                            <br /><br /><br />
                            <button type="submit" name="action" class="btn btn-danger" id="btn-remove-menus" value="remove" style="width: 100px;">
                                <i class="ti ti-square-arrow-left fs-4"></i>
                                {{ __('app.remove') }}
                            </button>
                        </div>
                        <div class="col-md-5 border p-3">
                            <table id="selected_menus" class="text-nowrap select-menu" width="100%">
                                <thead>
                                    <tr>
                                        <th>
                                            <h5 class="mb-3">{{ __('admin.selected_menus') }} : {{ count($selected_menus) }}</h5>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($selected_menus as $menu)
                                    <tr>
                                        <td>
                                            <input type="checkbox" id="selected_menus_{{ $menu->id }}" name="selected_menus[{{ $menu->id }}]" value="{{ $menu->id }}" class="form-check-input selected_menus">
                                            <label class="form-check-label" for="selected_menus_{{ $menu->id }}">{{ get_menu_name($menu) }}</label>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </form>
            </section>
        </div>
    </div>
</div>

<?php 
function get_menu_name($menu)
{
    $menu_level1 = $menu->menu_level1;
    $menu_level2 = $menu->menu_level2;
    $menu_level3 = $menu->menu_level3;
    $position = $menu->position;

    $return = "";
    $return .= "[$position] ";
    if ($menu_level1)
    {
        $return .= __("menus.$menu_level1");
        if ($menu_level2)
        {
            $return .= " > " . __("menus.$menu_level2");
            if ($menu_level3)
            {
                $return .= " > " . __("menus.$menu_level3");
            }
        }
    }

    return $return;
}
?>

<script type="text/javascript">
    $(document).ready(function() {
        $('#available_menus').DataTable(config);
        $('#selected_menus').DataTable(config);
        $('.dataTables_filter label').addClass('w-100');
        $('.dataTables_filter input[type="search"]').addClass('form-control w-100');

        $('.available_menus').on('change', function() {
            if ($('.available_menus:checked').length > 0) {
                $('#btn-add-menus').prop('disabled', false);
            } else {
                $('#btn-add-menus').prop('disabled', true);
            }
        }).change();

        $('.selected_menus').on('change', function() {
            if ($('.selected_menus:checked').length > 0) {
                $('#btn-remove-menus').prop('disabled', false);
            } else {
                $('#btn-remove-menus').prop('disabled', true);
            }
        }).change();
    });
</script>