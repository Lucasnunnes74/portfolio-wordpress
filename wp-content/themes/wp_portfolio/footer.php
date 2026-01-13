<footer class="footer">
    <div class="container">
        <ul class="menu-footer list-unstyled d-flex justify-content-center align-items-center flex-column flex-md-row gap-5">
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
        <div class="d-flex justify-content-between align-items-center flex-column flex-sm-row">
            <img class="logo__footer" src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-blue-red.webp" alt="Lucas Santos" title="Lucas Santos">
            <h2 class="fw-normal fs-6 text-center">Development by Lucas;</h2>
        </div>
        <div class="social">
            <div class="tooltip-container">
                <img class="logo_ingles" src="<?php echo get_template_directory_uri(); ?>/assets/images/wizard.webp" alt="Wizard">
                <span class="tooltip-text">Wizard - Nível de Inglês: Básico/Intermediário</span>
            </div>
            <!-- VARIÁVEIS DAS URLS -->
            <?php
            $urlLinkedIn = 'https://www.linkedin.com/in/lucas-santos-da-silva/';
            $urlLinkedIn = 'https://www.linkedin.com/in/lucas-santos-da-silva/';
            $urlGithub = 'https://github.com/Lucasnunnes74';
            $urlCurriculo = get_template_directory_uri() . '/assets/pdf/curriculo-lucas-santos.pdf';
            $urlWhatsapp = '5511981984265';
            ?>
            <a href="<?= esc_url($urlCurriculo) ?>" download class="social__icons curriculo" title="Baixar Currículo">
                <i class="fas fa-file" aria-hidden="true"></i>
            </a>
            <a rel="nofollow" class="social__icons linkedin"
                href="<?= esc_url($urlLinkedIn) ?>" target="_blank" title="LinkedIn">
                <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
            </a>
            <a rel="nofollow" class="social__icons github"
                href="<?= esc_url($urlGithub) ?>" target="_blank" title="GitHub">
                <i class="fa-brands fa-github" aria-hidden="true"></i>
            </a>
            <a rel="nofollow" class="social__icons whatsapp"
                href="https://wa.me/<?= esc_url($urlWhatsapp) ?>" target="_blank" title="WhatsApp">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>

</html>