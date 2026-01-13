 <section id="experiencias" class="experiencias py-5 position-relative line">
     <div class="container">
         <h2 class="text-center pb-5">Experiências</h2>
         <div class="row">
             <?php
                // para adicionar mais sessões é só colocar o id no local da pagina que deseja scrollar e colocar o id na array abaixo.
                $experiencia = [
                    "Desenvolvedor Full Stack" => [
                        "empresa" => "GIT - Grupo Ideal Trends",
                        "tempo" => "07/2021 - 11/2025",
                        "detalhes" => [
                            "Atuação iniciada em nível Jr, com promoção de senioridade, assumindo responsabilidades no desenvolvimento e manutenção de sites e sistemas web com foco em performance, SEO técnico, escalabilidade e crescimento orgânico",
                            "Implementação de melhorias em SEO on-page e técnico",
                            "Desenvolvimento front-end com HTML, CSS, Bootstrap e JavaScript",
                            "Back-end com PHP e Python, criando soluções completas e escaláveis",
                            "Gestão de bancos de dados via phpMyAdmin",
                            "Criação de plataformas internas de apoio e validação",
                            "Atuação em liderança técnica e apoio ao time"
                        ]
                    ],
                    "Assistente de Helpdesk" => [
                        "empresa" => "Celcoin",
                        "tempo" => "12/2019 - 12/2020",
                        "detalhes" => [
                            "Suporte técnico e funcional a sistemas internos e clientes",
                            "Análise de logs para identificação de falhas",
                            "Consultas e apoio em SQL Server",
                            "Suporte técnico envolvendo C# e HTML5",
                            "Integrações com APIs em Python",
                            "Criação de relatórios e apresentações técnicas"
                        ]
                    ]
                ];

                renderExper($experiencia); ?>
         </div>
     </div>
 </section>