<?php
class SeminarioShortcodes {
    
    private $database;
    
    public function __construct() {
        $this->database = new SeminarioDatabase();
        
        add_shortcode('seminario_inscricao', array($this, 'shortcode_inscricao'));
        add_shortcode('seminario_paineis', array($this, 'shortcode_paineis'));
        add_shortcode('seminario_conferencistas', array($this, 'shortcode_conferencistas'));
        add_shortcode('seminario_observadores', array($this, 'shortcode_observadores'));
    }
    
    public function shortcode_inscricao($atts) {
        $paineis = $this->database->get_paineis();
        $limite_paineis = $this->database->get_configuracao('limite_paineis_por_pessoa');
        $inscricoes_abertas = $this->database->get_configuracao('inscricoes_abertas');
        
        if (!$inscricoes_abertas) {
            return '<div class="seminario-notice">As inscrições estão fechadas no momento.</div>';
        }
        
        ob_start();
        ?>
        <div class="seminario-inscricao-form">
            <h2>Inscrição - II Seminário Internacional Pró-Reparações</h2>
            
            <form id="seminario-form" method="post">
                <div class="seminario-form-row">
                    <div class="seminario-form-group">
                        <label for="nome">Nome Completo *</label>
                        <input type="text" id="nome" name="nome" required>
                    </div>
                    <div class="seminario-form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                </div>
                
                <div class="seminario-form-row">
                    <div class="seminario-form-group">
                        <label for="telefone">Telefone</label>
                        <input type="tel" id="telefone" name="telefone">
                    </div>
                    <div class="seminario-form-group">
                        <label for="pais">País</label>
                        <input type="text" id="pais" name="pais">
                    </div>
                </div>
                
                <div class="seminario-form-row">
                    <div class="seminario-form-group">
                        <label for="cidade">Cidade</label>
                        <input type="text" id="cidade" name="cidade">
                    </div>
                    <div class="seminario-form-group">
                        <label for="instituicao">Instituição</label>
                        <input type="text" id="instituicao" name="instituicao">
                    </div>
                </div>
                
                <div class="seminario-form-group">
                    <label for="cargo">Cargo/Função</label>
                    <input type="text" id="cargo" name="cargo">
                </div>
                
                <div class="seminario-form-group">
                    <label for="area_interesse">Área de Interesse</label>
                    <textarea id="area_interesse" name="area_interesse" rows="3"></textarea>
                </div>
                
                <div class="seminario-form-group">
                    <label>Painéis de Interesse (máximo <?php echo $limite_paineis; ?>)</label>
                    <div class="seminario-paineis-checkbox">
                        <?php foreach ($paineis as $painel): ?>
                            <label class="seminario-checkbox-label">
                                <input type="checkbox" name="paineis_escolhidos[]" value="<?php echo $painel->id; ?>">
                                <strong><?php echo esc_html($painel->titulo); ?></strong><br>
                                <small><?php echo date('d/m/Y', strtotime($painel->data_painel)) . ' - ' . date('H:i', strtotime($painel->hora_inicio)) . ' às ' . date('H:i', strtotime($painel->hora_fim)); ?></small>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="seminario-form-group">
                    <label for="necessidades_especiais">Necessidades Especiais</label>
                    <textarea id="necessidades_especiais" name="necessidades_especiais" rows="3" placeholder="Descreva qualquer necessidade especial para sua participação no evento"></textarea>
                </div>
                
                <div class="seminario-form-submit">
                    <button type="submit" id="seminario-submit-btn">Enviar Inscrição</button>
                </div>
            </form>
            
            <div id="seminario-message" class="seminario-message" style="display: none;"></div>
        </div>
        <?php
        return ob_get_clean();
    }
    
    public function shortcode_paineis($atts) {
        $paineis = $this->database->get_paineis();
        
        ob_start();
        ?>
        <div class="seminario-paineis-list">
            <h2>Painéis Temáticos</h2>
            
            <div class="seminario-paineis-grid">
                <?php foreach ($paineis as $painel): ?>
                    <div class="seminario-painel-item">
                        <h3><?php echo esc_html($painel->titulo); ?></h3>
                        <div class="seminario-painel-info">
                            <p><strong>Data:</strong> <?php echo date('d/m/Y', strtotime($painel->data_painel)); ?></p>
                            <p><strong>Horário:</strong> <?php echo date('H:i', strtotime($painel->hora_inicio)) . ' às ' . date('H:i', strtotime($painel->hora_fim)); ?></p>
                            <p><strong>Local:</strong> <?php echo esc_html($painel->local); ?></p>
                            <p><strong>Palestrantes:</strong> <?php echo esc_html($painel->palestrantes); ?></p>
                            <?php if ($painel->mediador): ?>
                                <p><strong>Mediador:</strong> <?php echo esc_html($painel->mediador); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="seminario-painel-descricao">
                            <p><?php echo esc_html($painel->descricao); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
    
    public function shortcode_conferencistas($atts) {
        $conferencistas = $this->database->get_conferencistas();
        
        ob_start();
        ?>
        <div class="seminario-conferencistas-list">
            <h2>Conferencistas</h2>
            
            <div class="seminario-conferencistas-grid">
                <?php foreach ($conferencistas as $conferencista): ?>
                    <div class="seminario-conferencista-item">
                        <div class="seminario-conferencista-foto">
                            <?php if ($conferencista->foto_url): ?>
                                <img src="<?php echo esc_url($conferencista->foto_url); ?>" alt="<?php echo esc_attr($conferencista->nome); ?>">
                            <?php else: ?>
                                <div class="seminario-foto-placeholder">
                                    <span>Foto não disponível</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="seminario-conferencista-info">
                            <h3><?php echo esc_html($conferencista->nome); ?></h3>
                            <p class="seminario-cargo"><?php echo esc_html($conferencista->cargo); ?></p>
                            <p class="seminario-instituicao"><?php echo esc_html($conferencista->instituicao); ?></p>
                            <p class="seminario-pais"><?php echo esc_html($conferencista->pais); ?></p>
                            <div class="seminario-biografia">
                                <p><?php echo esc_html($conferencista->biografia); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
    
    public function shortcode_observadores($atts) {
        $observadores = $this->database->get_observadores();
        
        ob_start();
        ?>
        <div class="seminario-observadores-list">
            <h2>Observadores Internacionais</h2>
            
            <div class="seminario-observadores-grid">
                <?php foreach ($observadores as $observador): ?>
                    <div class="seminario-observador-item">
                        <div class="seminario-observador-foto">
                            <?php if ($observador->foto_url): ?>
                                <img src="<?php echo esc_url($observador->foto_url); ?>" alt="<?php echo esc_attr($observador->nome); ?>">
                            <?php else: ?>
                                <div class="seminario-foto-placeholder">
                                    <span>Foto não disponível</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="seminario-observador-info">
                            <h3><?php echo esc_html($observador->nome); ?></h3>
                            <p class="seminario-cargo"><?php echo esc_html($observador->cargo); ?></p>
                            <p class="seminario-instituicao"><?php echo esc_html($observador->instituicao); ?></p>
                            <p class="seminario-pais"><?php echo esc_html($observador->pais); ?></p>
                            <div class="seminario-biografia">
                                <p><?php echo esc_html($observador->biografia); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}
