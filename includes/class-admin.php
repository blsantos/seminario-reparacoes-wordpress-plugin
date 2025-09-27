<?php
class SeminarioAdmin {
    
    private $database;
    
    public function __construct() {
        $this->database = new SeminarioDatabase();
        add_action('admin_menu', array($this, 'add_admin_menu'));
    }
    
    public function add_admin_menu() {
        add_menu_page(
            'Seminário Reparações',
            'Seminário',
            'manage_options',
            'seminario-dashboard',
            array($this, 'dashboard_page'),
            'dashicons-groups',
            30
        );
        
        add_submenu_page(
            'seminario-dashboard',
            'Dashboard',
            'Dashboard',
            'manage_options',
            'seminario-dashboard',
            array($this, 'dashboard_page')
        );
        
        add_submenu_page(
            'seminario-dashboard',
            'Inscrições',
            'Inscrições',
            'manage_options',
            'seminario-inscricoes',
            array($this, 'inscricoes_page')
        );
        
        add_submenu_page(
            'seminario-dashboard',
            'Painéis',
            'Painéis',
            'manage_options',
            'seminario-paineis',
            array($this, 'paineis_page')
        );
        
        add_submenu_page(
            'seminario-dashboard',
            'Conferencistas',
            'Conferencistas',
            'manage_options',
            'seminario-conferencistas',
            array($this, 'conferencistas_page')
        );
        
        add_submenu_page(
            'seminario-dashboard',
            'Observadores',
            'Observadores',
            'manage_options',
            'seminario-observadores',
            array($this, 'observadores_page')
        );
        
        add_submenu_page(
            'seminario-dashboard',
            'Configurações',
            'Configurações',
            'manage_options',
            'seminario-configuracoes',
            array($this, 'configuracoes_page')
        );
    }
    
    public function dashboard_page() {
        $stats = $this->database->get_estatisticas();
        ?>
        <div class="wrap seminario-admin">
            <h1>Dashboard - II Seminário Internacional Pró-Reparações</h1>
            
            <div class="seminario-stats">
                <div class="seminario-stat-card">
                    <h3>Total de Inscrições</h3>
                    <div class="seminario-stat-number"><?php echo $stats['total_inscricoes']; ?></div>
                </div>
                <div class="seminario-stat-card">
                    <h3>Inscrições Hoje</h3>
                    <div class="seminario-stat-number"><?php echo $stats['inscricoes_hoje']; ?></div>
                </div>
                <div class="seminario-stat-card">
                    <h3>Esta Semana</h3>
                    <div class="seminario-stat-number"><?php echo $stats['inscricoes_semana']; ?></div>
                </div>
                <div class="seminario-stat-card">
                    <h3>País Mais Comum</h3>
                    <div class="seminario-stat-number" style="font-size: 18px;"><?php echo $stats['pais_mais_comum'] ?: 'N/A'; ?></div>
                </div>
            </div>
            
            <div class="seminario-stats">
                <div class="seminario-stat-card">
                    <h3>Total de Painéis</h3>
                    <div class="seminario-stat-number"><?php echo $stats['total_paineis']; ?></div>
                </div>
                <div class="seminario-stat-card">
                    <h3>Conferencistas</h3>
                    <div class="seminario-stat-number"><?php echo $stats['total_conferencistas']; ?></div>
                </div>
                <div class="seminario-stat-card">
                    <h3>Observadores</h3>
                    <div class="seminario-stat-number"><?php echo $stats['total_observadores']; ?></div>
                </div>
            </div>
            
            <div class="seminario-info">
                <h2>Informações do Evento</h2>
                <p><strong>Nome:</strong> II Seminário Internacional Pró-Reparações: Um Projeto de Nação</p>
                <p><strong>Data:</strong> 10 a 14 de Novembro de 2025</p>
                <p><strong>Local:</strong> Belo Horizonte - MG</p>
                <p><strong>Organização:</strong> Coletivo Minas Pró-Reparações</p>
            </div>
            
            <div class="seminario-shortcodes">
                <h2>Shortcodes Disponíveis</h2>
                <p><code>[seminario_inscricao]</code> - Formulário de inscrição</p>
                <p><code>[seminario_paineis]</code> - Lista de painéis</p>
                <p><code>[seminario_conferencistas]</code> - Lista de conferencistas</p>
                <p><code>[seminario_observadores]</code> - Lista de observadores</p>
            </div>
        </div>
        <?php
    }
    
    public function inscricoes_page() {
        // Processar ações
        if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
            $this->database->delete_inscricao(intval($_GET['id']));
            echo '<div class="notice notice-success"><p>Inscrição excluída com sucesso!</p></div>';
        }
        
        $search = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';
        $inscricoes = $this->database->get_inscricoes($search);
        ?>
        <div class="wrap seminario-admin">
            <h1>Gestão de Inscrições</h1>
            
            <div class="seminario-search">
                <form method="get">
                    <input type="hidden" name="page" value="seminario-inscricoes">
                    <input type="search" name="s" value="<?php echo esc_attr($search); ?>" placeholder="Buscar por nome, email ou país...">
                    <input type="submit" class="button" value="Buscar">
                </form>
            </div>
            
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>País</th>
                        <th>Painéis Escolhidos</th>
                        <th>Data Inscrição</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($inscricoes)): ?>
                        <tr>
                            <td colspan="6" class="seminario-empty-state">Nenhuma inscrição encontrada.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($inscricoes as $inscricao): ?>
                            <tr>
                                <td><strong><?php echo esc_html($inscricao->nome); ?></strong></td>
                                <td><?php echo esc_html($inscricao->email); ?></td>
                                <td><?php echo esc_html($inscricao->pais); ?></td>
                                <td>
                                    <?php 
                                    if ($inscricao->paineis_escolhidos) {
                                        $paineis_ids = explode(',', $inscricao->paineis_escolhidos);
                                        $paineis = $this->database->get_paineis();
                                        foreach ($paineis_ids as $painel_id) {
                                            foreach ($paineis as $painel) {
                                                if ($painel->id == $painel_id) {
                                                    echo '<span class="seminario-painel-tag">' . esc_html(substr($painel->titulo, 0, 30)) . '...</span> ';
                                                    break;
                                                }
                                            }
                                        }
                                    }
                                    ?>
                                </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($inscricao->data_inscricao)); ?></td>
                                <td>
                                    <button class="seminario-btn-view" onclick="viewInscricao(<?php echo $inscricao->id; ?>)">Ver Detalhes</button>
                                    <a href="?page=seminario-inscricoes&action=delete&id=<?php echo $inscricao->id; ?>" 
                                       class="seminario-btn-delete" 
                                       onclick="return confirm('Tem certeza que deseja excluir esta inscrição?')">Excluir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Modal para detalhes da inscrição -->
        <div id="seminario-modal" class="seminario-modal">
            <div class="seminario-modal-content">
                <span class="seminario-modal-close">&times;</span>
                <div id="seminario-modal-body"></div>
            </div>
        </div>
        <?php
    }
    
    public function paineis_page() {
        $paineis = $this->database->get_paineis();
        ?>
        <div class="wrap seminario-admin">
            <h1>Painéis Temáticos</h1>
            
            <div class="seminario-paineis-grid">
                <?php foreach ($paineis as $painel): ?>
                    <div class="seminario-painel-card">
                        <h3><?php echo esc_html($painel->titulo); ?></h3>
                        <p><strong>Data:</strong> <?php echo date('d/m/Y', strtotime($painel->data_painel)); ?></p>
                        <p><strong>Horário:</strong> <?php echo date('H:i', strtotime($painel->hora_inicio)) . ' às ' . date('H:i', strtotime($painel->hora_fim)); ?></p>
                        <p><strong>Local:</strong> <?php echo esc_html($painel->local); ?></p>
                        <p><strong>Palestrantes:</strong> <?php echo esc_html($painel->palestrantes); ?></p>
                        <?php if ($painel->mediador): ?>
                            <p><strong>Mediador:</strong> <?php echo esc_html($painel->mediador); ?></p>
                        <?php endif; ?>
                        <p><?php echo esc_html(substr($painel->descricao, 0, 150)) . '...'; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
    }
    
    public function conferencistas_page() {
        $conferencistas = $this->database->get_conferencistas();
        ?>
        <div class="wrap seminario-admin">
            <h1>Conferencistas</h1>
            
            <div class="seminario-conferencistas-grid">
                <?php foreach ($conferencistas as $conferencista): ?>
                    <div class="seminario-conferencista-card">
                        <div class="seminario-conferencista-foto">
                            <?php if ($conferencista->foto_url): ?>
                                <img src="<?php echo esc_url($conferencista->foto_url); ?>" alt="<?php echo esc_attr($conferencista->nome); ?>">
                            <?php else: ?>
                                <div style="display: flex; align-items: center; justify-content: center; height: 100%; background: #f0f0f0; color: #666;">
                                    Foto não disponível
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="seminario-conferencista-info">
                            <h3><?php echo esc_html($conferencista->nome); ?></h3>
                            <div class="cargo"><?php echo esc_html($conferencista->cargo); ?></div>
                            <div class="instituicao"><?php echo esc_html($conferencista->instituicao); ?></div>
                            <div class="pais"><?php echo esc_html($conferencista->pais); ?></div>
                            <div class="biografia"><?php echo esc_html(substr($conferencista->biografia, 0, 200)) . '...'; ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
    }
    
    public function observadores_page() {
        $observadores = $this->database->get_observadores();
        ?>
        <div class="wrap seminario-admin">
            <h1>Observadores Internacionais</h1>
            
            <div class="seminario-observadores-grid">
                <?php foreach ($observadores as $observador): ?>
                    <div class="seminario-observador-card">
                        <div class="seminario-observador-foto">
                            <?php if ($observador->foto_url): ?>
                                <img src="<?php echo esc_url($observador->foto_url); ?>" alt="<?php echo esc_attr($observador->nome); ?>">
                            <?php else: ?>
                                <div style="display: flex; align-items: center; justify-content: center; height: 100%; background: #f0f0f0; color: #666;">
                                    Foto não disponível
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="seminario-observador-info">
                            <h3><?php echo esc_html($observador->nome); ?></h3>
                            <div class="cargo"><?php echo esc_html($observador->cargo); ?></div>
                            <div class="instituicao"><?php echo esc_html($observador->instituicao); ?></div>
                            <div class="pais"><?php echo esc_html($observador->pais); ?></div>
                            <div class="biografia"><?php echo esc_html(substr($observador->biografia, 0, 200)) . '...'; ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
    }
    
    public function configuracoes_page() {
        if (isset($_POST['submit'])) {
            $this->database->update_configuracao('evento_nome', sanitize_text_field($_POST['evento_nome']));
            $this->database->update_configuracao('evento_data_inicio', sanitize_text_field($_POST['evento_data_inicio']));
            $this->database->update_configuracao('evento_data_fim', sanitize_text_field($_POST['evento_data_fim']));
            $this->database->update_configuracao('inscricoes_abertas', intval($_POST['inscricoes_abertas']));
            $this->database->update_configuracao('limite_paineis_por_pessoa', intval($_POST['limite_paineis_por_pessoa']));
            $this->database->update_configuracao('email_confirmacao', intval($_POST['email_confirmacao']));
            $this->database->update_configuracao('organizacao_principal', sanitize_text_field($_POST['organizacao_principal']));
            
            echo '<div class="notice notice-success"><p>Configurações salvas com sucesso!</p></div>';
        }
        
        $evento_nome = $this->database->get_configuracao('evento_nome');
        $evento_data_inicio = $this->database->get_configuracao('evento_data_inicio');
        $evento_data_fim = $this->database->get_configuracao('evento_data_fim');
        $inscricoes_abertas = $this->database->get_configuracao('inscricoes_abertas');
        $limite_paineis = $this->database->get_configuracao('limite_paineis_por_pessoa');
        $email_confirmacao = $this->database->get_configuracao('email_confirmacao');
        $organizacao_principal = $this->database->get_configuracao('organizacao_principal');
        ?>
        <div class="wrap seminario-admin">
            <h1>Configurações do Seminário</h1>
            
            <form method="post" action="">
                <table class="form-table">
                    <tr>
                        <th scope="row">Nome do Evento</th>
                        <td>
                            <input type="text" name="evento_nome" value="<?php echo esc_attr($evento_nome); ?>" class="regular-text" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Data de Início</th>
                        <td>
                            <input type="date" name="evento_data_inicio" value="<?php echo esc_attr($evento_data_inicio); ?>" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Data de Término</th>
                        <td>
                            <input type="date" name="evento_data_fim" value="<?php echo esc_attr($evento_data_fim); ?>" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Inscrições Abertas</th>
                        <td>
                            <label>
                                <input type="checkbox" name="inscricoes_abertas" value="1" <?php checked($inscricoes_abertas, 1); ?> />
                                Permitir novas inscrições
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Limite de Painéis por Pessoa</th>
                        <td>
                            <input type="number" name="limite_paineis_por_pessoa" value="<?php echo esc_attr($limite_paineis); ?>" min="1" max="10" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Email de Confirmação</th>
                        <td>
                            <label>
                                <input type="checkbox" name="email_confirmacao" value="1" <?php checked($email_confirmacao, 1); ?> />
                                Enviar email de confirmação automático
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Organização Principal</th>
                        <td>
                            <input type="text" name="organizacao_principal" value="<?php echo esc_attr($organizacao_principal); ?>" class="regular-text" />
                        </td>
                    </tr>
                </table>
                
                <?php submit_button('Salvar Configurações'); ?>
            </form>
        </div>
        <?php
    }
}
