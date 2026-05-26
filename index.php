<?php include_once 'header.php'; ?>

<style>
    .hero-venda {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 40px;
        padding: 50px 0;
    }
    .badge-tech {
        background: #e67e22;
        color: white;
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: bold;
        text-transform: uppercase;
    }

  // CARDS TÉCNICOS E CONECTIVIDADE 
    .container-cards-tecnicos {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
    }
    .card-tecnico {
        background: white;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        flex: 1;
        text-align: center;
        border-bottom: 3px solid #27ae60;
        transition: transform 0.3s;
    }
    .card-tecnico:hover {
        transform: translateY(-3px);
    }
    .card-smart {
        border-bottom-color: #3498db; 
    }

     // RODAPÉ SOCIAL 
    .container-opcional-social {
        margin-top: 60px;
        padding: 30px;
        background: #f8f9fa;
        border-radius: 15px;
        border: 1px solid #e0e0e0;
        margin-bottom: 50px;
    }

    /* CONTAINER DE IMAGENS (COLUNA DIREITA) */
    .coluna-imagens {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 20px;
        align-items: flex-end;
    }

    @media (max-width: 768px) {
        .hero-venda { flex-direction: column; text-align: center; }
        .container-cards-tecnicos { flex-direction: column; }
        .hero-venda div { text-align: center !important; }
        .coluna-imagens { align-items: center; }
    }
</style>

<div class="container">
    
    <div class="hero-venda">
        <div style="flex: 1.2;">
            <span class="badge-tech">Pet Tech 2026</span>
            <h1 style="color: #2c3e50; font-size: 2.8rem; margin: 15px 0;">DogsFood Smart</h1>
            
            <p style="font-size: 1.1rem; color: #555; line-height: 1.6; margin-bottom: 25px;">
                O alimentador inteligente que utiliza <strong>sensores de aproximação e nível</strong> para garantir que seu pet nunca fique sem água ou ração, mesmo na sua ausência.
            </p>

            <div class="container-cards-tecnicos">
                <div class="card-tecnico">
                    <strong>🤖 Automação</strong><br>
                    <small>Liberação via sensor de presença.</small>
                </div>
                <div class="card-tecnico">
                    <strong>📊 Precisão</strong><br>
                    <small>Monitoramento real de estoque.</small>
                </div>
                <div class="card-tecnico card-smart">
                    <strong>🏠 Smart Home</strong><br>
                    <small>Samsung SmartThings.</small>
                </div>
            </div>

            <p style="font-size: 0.95rem; color: #666; border-left: 3px solid #3498db; padding-left: 15px; margin-bottom: 30px;">
                <strong>Samsung House:</strong> Compatível com <strong>Android e iOS</strong>. Receba alertas e monitore o estoque de ração/água em tempo real pelo ecossistema SmartThings.
            </p>

            <div style="margin-bottom: 30px;">
                <span style="font-size: 2.2rem; color: #27ae60; font-weight: bold;">R$ 299,00</span>
                <p style="margin: 0; font-size: 0.85rem; color: #7f8c8d;">Disponível para entrega imediata</p>
            </div>

            <div style="display: flex; gap: 15px;">
                <a href="carrinho.php?add=1" style="background: #2c3e50; color: white; padding: 15px 35px; text-decoration: none; border-radius: 5px; font-weight: bold; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
                    🛒 COMPRAR AGORA
                </a>
                <a href="sobre.php" style="background: transparent; color: #2c3e50; border: 2px solid #2c3e50; padding: 13px 30px; text-decoration: none; border-radius: 5px; font-weight: bold;">
                    SAIBA MAIS
                </a>
            </div>
        </div>

        <div class="coluna-imagens">
            <img src="imagens_/dogsfood.png" alt="Produto DogsFood Smart" 
                 style="width: 100%; max-width: 450px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.15);">
            
            <img src="imagens_/Alimentador.png" alt="Detalhes DogsFood" 
                 style="width: 100%; max-width: 450px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.15);">
        </div>
    </div>

    <div class="container-opcional-social">
        <div style="display: flex; align-items: center; gap: 20px;">
            <div style="font-size: 2.5rem;">🌍</div>
            <div>
                <h4 style="margin: 0; color: #2c3e50;">Projeto Social & Sustentabilidade</h4>
                <p style="margin: 5px 0; color: #7f8c8d; font-size: 1.1rem; line-height: 1.5;">
                    Nossa tecnologia também é adaptável para ONGs e órgãos públicos. O DogsFood pode ser instalado em praças e abrigos para auxiliar animais em situação de vulnerabilidade. 
                    <a href="sobre.php" style="color: #3498db; text-decoration: none; font-weight: bold;">Saiba mais sobre a nossa equipe e parcerias.</a>
                </p>
            </div>
        </div>
    </div>

</div>

<?php include_once 'footer.php'; ?>