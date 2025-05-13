@section('devicesSupportedFilterInput')
    <div class="filter-input devices-supported">
        <?php
        $selectionLabel = '';
        $selectedDevices = \App\Support\SoftwareFilters::getOptimizeSelectedFilters('devices');

        if (sizeof($selectedDevices) == 1)
            $selectionLabel = array_values($selectedDevices)[0];
        else if (sizeof($selectedDevices) > 1)
            $selectionLabel = sizeof($selectedDevices) . ' Selections';
        ?>
        <label class="filterLabel">Devices Supported</label>
        <ul>
            <?php
            $devicesList = \App\Support\SoftwareFilters::getAllowedSoftwareFilters('devices');
            $counter = 0;

            foreach ($devicesList as $index => $device) {

                $checked = (in_array($device, $selectedDevices, true)) ? 'checked' : '';
                ?>
            <li>
                <label class="{{ $checked }}" for="devices-{{ $counter }}">
                    <input id="devices-{{ $counter }}" name="devices[{{ $counter }}]" {{ $checked }} type="checkbox"
                           data_name="{{ $device }}" value="{{ urlencode( $device ) }}">{{ $device }}
                </label>
            </li>
                <?php
                ++$counter;
            }
            ?>
        </ul>
    </div>
@endsection
