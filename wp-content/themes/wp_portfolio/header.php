    <?php require_once get_template_directory() . '/head.php';    ?>
    </head>

    <body <?php body_class(); ?>>
        <header>
            <section class="top-bar">
                <nav class="navbar navbar-expand-lg navbar-light fixed-top">
                    <div class="container">
                        <a class="navbar-brand logo" title="Logo do meu portfólio" href="#">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.webp" alt="Logo do meu portfólio" title="Logo do meu portfólio">
                        </a>
                        <!-- BOTÃO MOBILE -->
                        <button
                            class="navbar-toggler "
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#mainMenu"
                            aria-controls="mainMenu"
                            aria-expanded="false"
                            aria-label="Abrir menu">
                            <span class="navbar-toggler-icon btn-nav"></span>
                        </button>
                        <!-- MENU -->
                        <div class="collapse navbar-collapse" id="mainMenu">
                            <ul class="navbar-nav align-items-md-center align-items-end ms-auto mb-2 mb-lg-0">
                                <?php
                                // para adicionar mais sessões é só colocar o id no local da pagina que deseja scrollar e colocar o id na array abaixo.
                                $menu = [
                                    "Sobre" => [
                                        "url" => "#sobre"
                                    ],
                                    "Stacks" => [
                                        "url" => "#stacks",
                                    ],
                                    "Experiências" => [
                                        "url" => "#experiencias",
                                    ],
                                    "Soft Skills" => [
                                        "url" => "#soft-skills",
                                    ],
                                    "Contato" => [
                                        "url" => "#contato"
                                    ]
                                ];
                                renderMenu($menu); ?>
                            </ul>
                        </div>

                    </div>
                </nav>
            </section>
        </header>