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
        <label class="filterLabel">Target Company Size</label>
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
