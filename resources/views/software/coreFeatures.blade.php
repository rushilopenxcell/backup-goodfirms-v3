@section('coreFeatures')
    @if (isset($software['categories']))
        <section id="features" class="coreFeaturesWrapper">
            <div class="container">
                <h2>{{ $software->name }} Core Features<button type="button" aria-label="Collapse" class="collapse"></button></h2>
                <div class="coreFeaturesWrapperContainer">
                    <?php

                        $countRow = 0;
                        foreach ($software['categories'] as $sk => $val)
                        {
                            if (in_array($val['type'], $isActiveSoftwareMenuList)){
                                $category_name = str_replace("Software","",$val['category_name']);
                                if(isset($val['options']))
                                {
                                ?>
                                <div class="coreFeatureSection <?= ($countRow == 0)?'open':''; ?>">
                                    <h3><div class="feature-title"><?= $category_name; ?><a title="<?= $category_name; ?>" href="{{url($val['type'])}}/" target="_blank"><svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"><path d="M2.857 0a.67.67 0 0 1 .714.714.67.67 0 0 1-.714.714h-1c-.214 0-.429.214-.429.429v6.286c0 .214.214.429.429.429h6.286c.214 0 .429-.214.429-.429v-1a.67.67 0 0 1 .714-.714.67.67 0 0 1 .714.714v1c0 1-.857 1.857-1.857 1.857H1.857C.857 10 0 9.143 0 8.143V1.857C0 .857.857 0 1.857 0h1zm6.429 0c.393 0 .666.24.708.61L10 .714v3.214a.67.67 0 0 1-.714.714c-.393 0-.666-.24-.708-.61l-.006-.104v-1.5L6.071 5c-.143.143-.429.214-.571.214S5.143 5.143 5 5c-.19-.254-.212-.677-.063-.969L5 3.929l2.571-2.5h-1.5a.67.67 0 0 1-.714-.714c0-.393.24-.666.61-.708L6.071 0h3.214z" fill="#3A7AF3"/></svg></a></div><button type="button" class="collapse"></button></h3>
                                    <ul class="coreFeatureList">
                                        <?php
                                        $service_options = $val['options'];
                                        foreach( $service_options as $service ) :
                                            ?>
                                            <li><?= $service ?></li>
                                            <?php
                                        endforeach;

                                        ?>
                                    </ul>
                                </div>
                                <?php
                                }
                                $countRow++;
                            }
                        }
                    ?>
                </div>
            </div>
        </section>
    @endif
@endsection
