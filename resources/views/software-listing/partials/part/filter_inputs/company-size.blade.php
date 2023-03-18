@section('companySizeFilterInput')
    <div class="filter-input target-company-size">
        <?php
            $selectionLabel = '';
            $selectedUsers = \App\Support\SoftwareFilters::getOptimizeSelectedFilters('users');

            if( sizeof( $selectedUsers ) == 1 )
                $selectionLabel = array_values($selectedUsers)[0];
            else if( sizeof( $selectedUsers ) > 1 )
                $selectionLabel = sizeof( $selectedUsers ) . ' Selections';
        ?>
        <button type="button" class="filter-selection {{ ( !empty( $selectedUsers ) ) ? 'selected' : '' }}">Target Company Size
            <span class="filter-selected">{{ $selectionLabel }}</span>
            <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
            </svg>
        </button>
        <ul>
            <?php
                $usersList = \App\Support\SoftwareFilters::getAllowedSoftwareFilters('users');
                $counter = 0;

                foreach ($usersList as $index => $user) {

                    $checked = ( in_array( $user, $selectedUsers ) ) ? 'checked' : '';
                    ?>
                        <li>
                            <label class="{{ $checked }}" for="users-{{ $counter }}">
                                <input id="users-{{ $counter }}"
                                       name="users[{{ $counter }}]"
                                       {{ $checked }}
                                       type="checkbox"
                                       data_name="{{ $user }}"
                                       value="{{ urlencode( $index ) }}">{{ $user }}
                            </label>
                        </li>
                    <?php
                    $counter = $counter + 1;
                }
            ?>
        </ul>
    </div>
@endsection
