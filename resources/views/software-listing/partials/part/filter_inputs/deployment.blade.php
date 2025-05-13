@section('deploymentFilterInput')
    <div class="filter-input filter-deployment">
        <?php
        $selectionLabel = '';
        $selectedDeployments = \App\Support\SoftwareFilters::getOptimizeSelectedFilters('deployments');

        if (sizeof($selectedDeployments) == 1)
            $selectionLabel = array_values($selectedDeployments)[0];
        else if (sizeof($selectedDeployments) > 1)
            $selectionLabel = sizeof($selectedDeployments) . ' Selections';
        ?>
        <label class="filterLabel">Deployment</label>
        <ul>
            <?php
            $deploymentsList = \App\Support\SoftwareFilters::getAllowedSoftwareFilters('deployments');
            $counter = 0;

            foreach ($deploymentsList as $index => $deployment) {

                $checked = (in_array($deployment, $selectedDeployments, true)) ? 'checked' : '';
                ?>
            <li>
                <label class="{{ $checked }}" for="deployments-{{ $counter }}">
                    <input id="deployments-{{ $counter }}"
                           name="deployments[{{ $counter }}]"
                           {{ $checked }}
                           type="checkbox"
                           data_name="{{ $deployment }}"
                           value="{{ urlencode( $index ) }}">{{ $deployment }}
                </label>
            </li>
                <?php
                ++$counter;
            }
            ?>
        </ul>
    </div>
@endsection
