<?php
/*
Plugin Name: Contato do Lucas Pro Corrigido
Description: Contato com scroll automático e mensagens.
Version: 2.1
Author: Lucas Santos
*/

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');
});

add_shortcode('form_contato', 'lc_form_contato');

function lc_form_contato()
{
    $output = '';
    $msg = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['lc_contato_msg'])) {
        $nome = sanitize_text_field($_POST['lc_contato_nome']);
        $email = sanitize_email($_POST['lc_contato_email']);
        $mensagem = sanitize_textarea_field($_POST['lc_contato_msg']);

        if ($nome && $email && $mensagem) {
            $enviado = wp_mail('seuemail@dominio.com', "Nova mensagem de $nome", $mensagem, "From: $email");
            if ($enviado) {
                $msg = '<div class="alert alert-success">Mensagem enviada com sucesso!</div>';
            } else {
                $msg = '<div class="alert alert-warning">Mensagem não enviada. Configure SMTP no WordPress.</div>';
            }
        } else {
            $msg = '<div class="alert alert-danger">Preencha todos os campos corretamente.</div>';
        }
    }

    $output .= '
    <div id="lc-contato-form-wrapper">
        <form method="post" class="lc-contato-form mt-3">
            <div class="lc-msg mb-3">' . $msg . '</div>
            <div class="mb-3">
                <input type="text" name="lc_contato_nome" class="form-control" placeholder="Seu nome" required>
            </div>
            <div class="mb-3">
                <input type="email" name="lc_contato_email" class="form-control" placeholder="Seu email" required>
            </div>
            <div class="mb-3">
                <textarea name="lc_contato_msg" class="form-control" rows="4" placeholder="Sua mensagem" required></textarea>
            </div>
            <button type="submit" class="btn btn-success">Enviar Mensagem</button>
        </form>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function(){
            var msg = document.querySelector("#lc-contato-form-wrapper .lc-msg");
            if(msg && msg.innerHTML.trim() !== ""){
                msg.scrollIntoView({behavior:"smooth"});
            }
        });
    </script>
    ';

    return $output;
}
