@section('researchBreadcrumb')
    <div class="breadcrumb">
        <ul itemscope itemtype="http://schema.org/BreadcrumbList">
            <li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                <a href="{{ url('/') }}">
                    <span>Home</span>
                </a>
                <meta itemprop="item" content="{{ url('/') }}">
                <meta itemprop="name" content="Home">
                <meta itemprop="position" content="1"/>
            </li>
            <?php

                $ptype = !empty($ptype) ? $ptype : '';
                $slug = !empty($slug) ? $slug : '';
                $child_slug = !empty($child_slug) ? $child_slug : '';
                $zohotitle = '';
                $position = 3;

                if( !empty($slug) ) {

                    $zohotitle = str_replace('-', ' ', $ptype);
                    ?>
                        <li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                            <a href="{{ url('research/' . $parent_type . '/' . $ptype) }}">
                                <span>{{ str_replace('-', ' ', $ptype) }}</span>
                            </a>
                            <meta itemprop="item" content="{{ url('research/' . $parent_type . '/' . $ptype) }}">
                            <meta itemprop="name" content="{{ str_replace('-', ' ', $ptype) }}">
                            <meta itemprop="position" content="2"/>
                        </li>
                    <?php
                        if( !empty($child_slug) ) {
                            ?>
                                <li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                                    <a href="{{ url('research/' . $parent_type . '/' . $ptype . '/' . $slug) }}">
                                        <span>{{ str_replace('-', ' ', $slug) }}</span>
                                    </a>
                                    <meta itemprop="item" content="{{ url('research/' . $parent_type . '/' . $ptype . '/' . $slug) }}">
                                    <meta itemprop="name" content="{{ str_replace('-', ' ', $slug) }}">
                                    <meta itemprop="position" content="3"/>
                                </li>
                            <?php
                            $position = 4;
                        }
                    ?>
                        <li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                            <?php
                                if( !empty($child_slug) ) {
                                    $ftitle = str_replace('-', ' ', $child_slug);
                                    ?>
                                        <a style="display:none" href="{{ url()->current() }}">
                                            <span>{{ $ftitle }}</span>
                                        </a>
                                        <meta itemprop="item" content="{{ url()->current() }}">
                                        <meta itemprop="name" content="{{ $ftitle  }}">
                                    <?php
                                    echo $ftitle;
                                    $zohotitle .= ' - ' . $ftitle;

                                } else if( !empty($slug) && $type == 'country' ) {
                                    ?>
                                        <meta itemprop="item" content="{{ url()->current() }}">
                                        <meta itemprop="name" content="{{ country_code_to_country($countrySlug)  }}">
                                        {{ country_code_to_country($countrySlug)  }}
                                    <?php

                                    $zohotitle .= ' - ' . country_code_to_country($countrySlug);

                                } else {

                                    $fslug = ucwords(str_replace('-', ' ', $slug));
                                    echo $fslug;
                                    $zohotitle .= ' - ' . $slug;
                                    ?>
                                        <meta itemprop="item" content="{{ url()->current() }}">
                                        <meta itemprop="name" content="<?= $fslug ?>">
                                    <?php
                                }
                            ?>
                            <meta itemprop="position" content="<?= $position ?>"/>
                        </li>
                    <?php
                } else {
                    ?>
                        <li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                            <?php
                                $lasttitle = str_replace('-', ' ', $ptype);
                                echo !empty($slug) ? ' > ' . country_code_to_country($slug) : '';
                                $lasttitle = ucwords($lasttitle);
                            ?>
                            <meta itemprop="item" content="{{ url()->current() }}">
                            <meta itemprop="name" content="<?= $lasttitle ?>">
                            <meta itemprop="position" content="2"/>
                            <?php
                                echo $lasttitle;
                                $zohotitle = $lasttitle;
                            ?>
                        </li>
                    <?php
                }
            ?>
        </ul>
    </div>
@endsection
