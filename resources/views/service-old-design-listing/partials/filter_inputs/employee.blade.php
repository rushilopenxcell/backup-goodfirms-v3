@section('employeeFilterInput')
    <div class="filter-input employee-filter" filter-param="service_employees">
        <?php
        $selectedEmployees = \App\Support\ServiceFilters::getOptimizeSelectedFilters('employees');
        $selectionLabel = '';

        if( sizeof( $selectedEmployees ) == 1 )
            $selectionLabel = array_values($selectedEmployees)[0];
        else if( sizeof( $selectedEmployees ) > 1 )
            $selectionLabel = sizeof( $selectedEmployees ) . ' Selections';
        ?>
        <button type="button" class="filter-selection {{ ( !empty( $selectedEmployees ) ) ? 'selected' : '' }}">Employees
            <span class="filter-selected">{{ $selectionLabel }}</span>
            <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
            </svg>
        </button>
        <ul>
            <?php
                $employeeList = \App\Support\ServiceFilters::getAllowedServiceFilters('employees');
                $counter = 0;

                foreach( $employeeList as $index => $employee ) {

                    $checked = ( in_array( $employee, $selectedEmployees ) ) ? 'checked' : '';
                    ?>
                        <li>
                            <label class="{{ $checked }}" data-label="employees-{{ $counter }}">
                                <input lab-index="employees-{{ $counter }}"
                                       name="employees[{{ $counter }}]"
                                       {{ $checked }}
                                       type="checkbox"
                                       data_name="{{ $employee }}"
                                       value="{{ urlencode( $employee ) }}">{{ $employee }}
                            </label>
                        </li>
                    <?php
                    $counter = $counter + 1;
                }
            ?>
        </ul>
    </div>
@endsection
