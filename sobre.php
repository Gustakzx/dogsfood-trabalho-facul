<?php include_once 'header.php'; ?>

<style>
    .sobre-header {
        background: #2c3e50;
        color: white;
        padding: 60px 20px;
        text-align: center;
        border-radius: 0 0 50px 50px;
        margin-bottom: 40px;
    }
    .secao-texto {
        line-height: 1.8;
        color: #444;
        margin-bottom: 40px;
    }

    /* estilo dos cardis  (Missão, Visão, Valores) */
    .grid-institucional {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin: 40px 0;
    }
    .card-institucional {
        background: #fdfdfd;
        padding: 30px 20px;
        border-radius: 15px;
        text-align: center;
        border-top: 5px solid #2c3e50;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        transition: transform 0.3s ease;
    }
    .card-institucional:hover {
        transform: translateY(-5px);
    }
    .card-institucional h3 {
        margin: 15px 0 10px;
        color: #2c3e50;
        font-size: 1.4rem;
    }
    .card-institucional p {
        font-size: 0.95rem;
        color: #666;
        line-height: 1.6;
        margin: 0;
    }
    .missao { border-top-color: #27ae60; }
    .visao { border-top-color: #2980b9; }
    .valores { border-top-color: #f39c12; }

    /* Estilo da Equipe */
    .grid-equipe {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 30px;
        margin-top: 30px;
    }
    .card-membro {
        background: #fff;
        padding: 30px 20px;
        border-radius: 15px;
        text-align: center;
        border-bottom: 4px solid #27ae60;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .card-membro:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    }
    .avatar-equipe {
        width: 120px;
        height: 120px;
        border-radius: 12px;
        margin-bottom: 20px;
        object-fit: contain;
        display: block;
    }
    .card-membro h4 { margin: 0; color: #2c3e50; font-size: 1.15rem; }
    .card-membro p { margin: 10px 0 5px; color: #27ae60; font-weight: bold; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; }
    .card-membro span { font-size: 0.85rem; color: #7f8c8d; line-height: 1.4; display: block; flex-grow: 1; }
</style>

<div class="sobre-header">
    <span style="font-size: 3rem;">🐕</span>
    <h1>Sobre o DogsFood</h1>
    <p>Conexão digital e automação com foco no bem-estar animal</p>
</div>

<div class="container">
    <div class="secao-texto">
        <h3 style="color: #2c3e50;">O Projeto</h3>
        <p>
            O <strong>DogsFood</strong> é um dispositivo <em>Pet Tech</em> automatizado que integra sensores de aproximação e nível para gerir a alimentação e hidratação animal. Nossa tecnologia visa eliminar o desperdício e garantir que pets residenciais ou animais em situação de rua tenham acesso constante a recursos básicos, mesmo na ausência de tutores.
        </p>
        
        <h3 style="color: #2c3e50;">Impacto Social</h3>
        <p>
            Além do uso doméstico, o projeto é uma solução viável para ONGs e o Setor Público. Ao implementar o DogsFood em praças e abrigos, transformamos a tecnologia em uma ferramenta de responsabilidade social, garantindo segurança alimentar e dignidade para animais comunitários por meio da automação inteligente.
        </p>
    </div>

    <div class="grid-institucional">
        <div class="card-institucional missao">
            <span style="font-size: 2.5rem;"></span>
            <h3>Missão</h3>
            <p>Prover soluções de Pet Tech que garantam o bem-estar animal através da automação inteligente e gestão de dados, assegurando nutrição digna para animais domésticos e em vulnerabilidade.</p>
        </div>

        <div class="card-institucional visao">
            <span style="font-size: 2.5rem;"></span>
            <h3>Visão</h3>
            <p>Ser a plataforma de referência em automação para o cuidado animal, reconhecida pela excelência técnica e impacto social positivo em cidades inteligentes e lares modernos.</p>
        </div>

        <div class="card-institucional valores">
            <span style="font-size: 2.5rem;"></span>
            <h3>Valores</h3>
            <p>Compromisso com o bem-estar animal, inovação tecnológica responsável, transparência de dados e responsabilidade com causas sociais e comunitárias.</p>
        </div>
    </div>

    <hr style="border: 0; border-top: 1px solid #eee; margin: 40px 0;">

    <h3 style="text-align: center; color: #2c3e50; margin-bottom: 40px;">Nossa Equipe</h3>
    <div class="grid-equipe">
        
        <div class="card-membro">
            <div class="avatar-equipe" style="font-size: 3.5rem; color: #bdc3c7; display: flex; align-items: center; justify-content: center;">👤</div>
            <h4>Phelipe Alves Cabral</h4>
            <p>Gestor Geral (CEO)</p>
            <span>Coordenação estratégica e parcerias corporativas.</span>
        </div>

        <div class="card-membro">
            <div class="avatar-equipe" style="font-size: 3.5rem; color: #bdc3c7; display: flex; align-items: center; justify-content: center;">👤</div>
            <h4>Gustavo Nogueira Rios</h4>
            <p>Diretor Técnico (CTO)</p>
            <span>Arquitetura de hardware e integração de sensores.</span>
        </div>

        <div class="card-membro">
            <div class="avatar-equipe" style="font-size: 3.5rem; color: #bdc3c7; display: flex; align-items: center; justify-content: center;">👤</div>
            <h4>Francisco Vinícius R. Vieira</h4>
            <p>Engenheiro de Software</p>
            <span>Desenvolvimento da programação e automação.</span>
        </div>

        <div class="card-membro">
            <img src="imagens_/avatar_Renan.png" alt="Renan Andrade" class="avatar-equipe" onerror="this.src='https://via.placeholder.com/120?text=👤'">
            <h4>Renan Andrade de Oliveira</h4>
            <p>Gestor de Riscos</p>
            <span>Testes de campo e segurança operacional.</span>
        </div>

        <div class="card-membro">
            <img src="imagens_/avatar_Eduardo.png" alt="José Eduardo" class="avatar-equipe" onerror="this.src='https://via.placeholder.com/120?text=👤'">
            <h4>José Eduardo G. L. Pereira</h4>
            <p>Gestor de Operações</p>
            <span>Logística e prototipagem física do dispositivo.</span>
        </div>

    </div>

    <div style="text-align: center; margin: 60px 0;">
        <a href="index.php" style="background: #2c3e50; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
            ← Voltar ao Início
        </a>
    </div>
</div>

<?php include_once 'footer.php'; ?>