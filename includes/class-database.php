<?php
class SeminarioDatabase {
    
    public function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        // Tabela de inscrições
        $sql_inscricoes = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}seminario_inscricoes (
            id int(11) NOT NULL AUTO_INCREMENT,
            nome varchar(255) NOT NULL,
            email varchar(255) NOT NULL,
            telefone varchar(50),
            pais varchar(100),
            cidade varchar(100),
            instituicao varchar(255),
            cargo varchar(255),
            area_interesse text,
            necessidades_especiais text,
            paineis_escolhidos text,
            data_inscricao datetime DEFAULT CURRENT_TIMESTAMP,
            status varchar(20) DEFAULT 'ativo',
            PRIMARY KEY (id)
        ) $charset_collate;";
        
        // Tabela de painéis
        $sql_paineis = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}seminario_paineis (
            id int(11) NOT NULL AUTO_INCREMENT,
            titulo varchar(255) NOT NULL,
            descricao text,
            data_painel date,
            hora_inicio time,
            hora_fim time,
            local varchar(255),
            palestrantes text,
            mediador varchar(255),
            vagas_disponiveis int(11) DEFAULT 100,
            status varchar(20) DEFAULT 'ativo',
            PRIMARY KEY (id)
        ) $charset_collate;";
        
        // Tabela de conferencistas
        $sql_conferencistas = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}seminario_conferencistas (
            id int(11) NOT NULL AUTO_INCREMENT,
            nome varchar(255) NOT NULL,
            cargo varchar(255),
            instituicao varchar(255),
            pais varchar(100),
            biografia text,
            foto_url varchar(500),
            paineis_participacao text,
            tipo varchar(50) DEFAULT 'conferencista',
            status varchar(20) DEFAULT 'ativo',
            PRIMARY KEY (id)
        ) $charset_collate;";
        
        // Tabela de observadores
        $sql_observadores = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}seminario_observadores (
            id int(11) NOT NULL AUTO_INCREMENT,
            nome varchar(255) NOT NULL,
            cargo varchar(255),
            instituicao varchar(255),
            pais varchar(100),
            biografia text,
            foto_url varchar(500),
            area_especialidade varchar(255),
            status varchar(20) DEFAULT 'ativo',
            PRIMARY KEY (id)
        ) $charset_collate;";
        
        // Tabela de configurações
        $sql_configuracoes = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}seminario_configuracoes (
            id int(11) NOT NULL AUTO_INCREMENT,
            chave varchar(100) NOT NULL UNIQUE,
            valor text,
            descricao text,
            PRIMARY KEY (id)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_inscricoes);
        dbDelta($sql_paineis);
        dbDelta($sql_conferencistas);
        dbDelta($sql_observadores);
        dbDelta($sql_configuracoes);
    }
    
    public function insert_initial_data() {
        $this->insert_paineis();
        $this->insert_conferencistas();
        $this->insert_observadores();
        $this->insert_configuracoes();
    }
    
    private function insert_paineis() {
        global $wpdb;
        
        $paineis = array(
            array(
                'titulo' => 'Reparações e justiça fiscal - o pagamento da dívida racial e o conserto dos elevadores quebrados',
                'descricao' => 'Painel sobre reparações econômicas e justiça fiscal para a população negra.',
                'data_painel' => '2025-11-10',
                'hora_inicio' => '15:00:00',
                'hora_fim' => '17:30:00',
                'local' => 'Assembleia Legislativa de Minas Gerais',
                'palestrantes' => 'Eliane Barbosa da Conceição, Mireille Fanon Mendès-France, Ndongo Samba Sylla',
                'mediador' => 'Douglas Belchior'
            ),
            array(
                'titulo' => 'Reparações - Enfrentando o contexto internacional hostil do neocolonialismo',
                'descricao' => 'Análise do contexto internacional e os desafios do neocolonialismo para as reparações.',
                'data_painel' => '2025-11-11',
                'hora_inicio' => '09:30:00',
                'hora_fim' => '12:00:00',
                'local' => 'Assembleia Legislativa de Minas Gerais',
                'palestrantes' => 'Ndongo Samba Sylla, Koulsy Lamko, Marcelo d\'Agostini',
                'mediador' => 'Maria da Consolação Rocha'
            ),
            array(
                'titulo' => 'Reparações - Enfrentando o contexto hostil da comunicação, da soberania digital e do racismo cibernético',
                'descricao' => 'Discussão sobre comunicação, soberania digital e combate ao racismo online.',
                'data_painel' => '2025-11-11',
                'hora_inicio' => '13:30:00',
                'hora_fim' => '15:30:00',
                'local' => 'Assembleia Legislativa de Minas Gerais',
                'palestrantes' => 'Eliara Ferreira, Beto Almeida',
                'mediador' => 'Tatiana Carvalho Costa'
            ),
            array(
                'titulo' => 'Reparações - Enfrentando o contexto hostil da perpetuação no poder das oligarquias via democracia eleitoral',
                'descricao' => 'Análise sobre oligarquias e democracia no contexto das reparações.',
                'data_painel' => '2025-11-11',
                'hora_inicio' => '16:00:00',
                'hora_fim' => '18:00:00',
                'local' => 'Assembleia Legislativa de Minas Gerais',
                'palestrantes' => 'Ndongo Samba Sylla, Ricardo Costa de Oliveira',
                'mediador' => 'A definir'
            ),
            array(
                'titulo' => 'Panafricanismo e a luta pró-reparações no Caribe e na Colômbia: lições a tirar',
                'descricao' => 'Experiências de reparações no Caribe e Colômbia.',
                'data_painel' => '2025-11-12',
                'hora_inicio' => '09:30:00',
                'hora_fim' => '12:00:00',
                'local' => 'Auditório da Faculdade de Engenharia da UFMG',
                'palestrantes' => 'David Comissiong, Eric Phillips, Agustin Lao-Montes',
                'mediador' => 'A definir'
            ),
            array(
                'titulo' => 'Panafricanismo e a luta pró-reparações em Angola, Moçambique e São Tomé e Príncipe',
                'descricao' => 'Experiências africanas de reparações e panafricanismo.',
                'data_painel' => '2025-11-12',
                'hora_inicio' => '13:20:00',
                'hora_fim' => '16:00:00',
                'local' => 'Auditório da Faculdade de Engenharia da UFMG',
                'palestrantes' => 'Elizabeth Cruz, Paulo Gamba, Conceição Queiroz, Maria das Neves',
                'mediador' => 'A definir'
            )
        );
        
        foreach ($paineis as $painel) {
            $wpdb->insert(
                $wpdb->prefix . 'seminario_paineis',
                $painel
            );
        }
    }
    
    private function insert_conferencistas() {
        global $wpdb;
        
        $conferencistas = array(
            array(
                'nome' => 'Anielle Franco',
                'cargo' => 'Ministra da Igualdade Racial',
                'instituicao' => 'Ministério da Igualdade Racial - Brasil',
                'pais' => 'Brasil',
                'biografia' => 'Anielle Franco é jornalista, ativista e política brasileira. Irmã da vereadora Marielle Franco, assassinada em 2018, Anielle se tornou uma das principais vozes na luta por justiça e igualdade racial no Brasil. Como Ministra da Igualdade Racial, lidera políticas públicas para combater o racismo estrutural.',
                'foto_url' => '',
                'paineis_participacao' => '1',
                'tipo' => 'ministra'
            ),
            array(
                'nome' => 'Macaé Evaristo',
                'cargo' => 'Ministra dos Direitos Humanos',
                'instituicao' => 'Ministério dos Direitos Humanos - Brasil',
                'pais' => 'Brasil',
                'biografia' => 'Macaé Evaristo é educadora, pesquisadora e política brasileira. Doutora em Educação, foi Secretária de Estado de Educação de Minas Gerais e tem ampla experiência em políticas públicas educacionais e de direitos humanos.',
                'foto_url' => '',
                'paineis_participacao' => '1',
                'tipo' => 'ministra'
            ),
            array(
                'nome' => 'Mireille Fanon Mendès-France',
                'cargo' => 'Presidente da Fundação Frantz Fanon',
                'instituicao' => 'Fundação Frantz Fanon - França',
                'pais' => 'França',
                'biografia' => 'Mireille Fanon-Mendès-France é jurista e ativista francesa, filha do renomado pensador Frantz Fanon. Especialista em direitos humanos, foi professora universitária e trabalhou para UNESCO e ONU. Como presidente da Fundação Frantz Fanon, promove debates sobre descolonização e justiça racial.',
                'foto_url' => '',
                'paineis_participacao' => '1',
                'tipo' => 'conferencista'
            ),
            array(
                'nome' => 'Ndongo Samba Sylla',
                'cargo' => 'Economista',
                'instituicao' => 'IDEAS - International Development Economics Associates',
                'pais' => 'Senegal',
                'biografia' => 'Ndongo Samba Sylla é economista senegalês, doutor em economia pela Universidade de Versailles. Especialista em neocolonialismo monetário e crítico do franco CFA. Autor de obras como "The Fair Trade Scandal" e "A Última Moeda Colonial da África".',
                'foto_url' => '',
                'paineis_participacao' => '1,2,4',
                'tipo' => 'conferencista'
            ),
            array(
                'nome' => 'Eliane Barbosa da Conceição',
                'cargo' => 'Professora e Diretora da Plataforma Justa',
                'instituicao' => 'UNILAB - Universidade da Integração Internacional da Lusofonia Afro-Brasileira',
                'pais' => 'Brasil',
                'biografia' => 'Eliane Barbosa da Conceição é doutora em Administração pela FGV e professora da UNILAB. Especialista em políticas públicas e justiça fiscal, é diretora da Plataforma Justa e pesquisadora das desigualdades raciais no Brasil.',
                'foto_url' => '',
                'paineis_participacao' => '1',
                'tipo' => 'conferencista'
            )
        );
        
        foreach ($conferencistas as $conferencista) {
            $wpdb->insert(
                $wpdb->prefix . 'seminario_conferencistas',
                $conferencista
            );
        }
    }
    
    private function insert_observadores() {
        global $wpdb;
        
        $observadores = array(
            array(
                'nome' => 'Angela Davis',
                'cargo' => 'Professora Emérita',
                'instituicao' => 'Universidade da Califórnia',
                'pais' => 'Estados Unidos',
                'biografia' => 'Angela Davis é uma das mais importantes ativistas pelos direitos civis e professora emérita da Universidade da Califórnia. Símbolo da luta contra o racismo e o sistema prisional, é autora de diversas obras sobre feminismo, abolicionismo e justiça social.',
                'foto_url' => '',
                'area_especialidade' => 'Direitos Civis, Abolicionismo Prisional'
            ),
            array(
                'nome' => 'Achille Mbembe',
                'cargo' => 'Professor e Filósofo',
                'instituicao' => 'Universidade de Witwatersrand',
                'pais' => 'África do Sul',
                'biografia' => 'Achille Mbembe é filósofo e teórico político camaronês, professor na Universidade de Witwatersrand. Autor de "Necropolítica" e "Crítica da Razão Negra", é uma das principais vozes do pensamento pós-colonial africano.',
                'foto_url' => '',
                'area_especialidade' => 'Filosofia Política, Pós-colonialismo'
            ),
            array(
                'nome' => 'Boaventura de Sousa Santos',
                'cargo' => 'Professor Catedrático',
                'instituicao' => 'Universidade de Coimbra',
                'pais' => 'Portugal',
                'biografia' => 'Boaventura de Sousa Santos é sociólogo português, professor catedrático da Universidade de Coimbra. Especialista em sociologia do direito e epistemologias do Sul, é autor de mais de 50 livros sobre globalização, democracia e direitos humanos.',
                'foto_url' => '',
                'area_especialidade' => 'Sociologia, Epistemologias do Sul'
            ),
            array(
                'nome' => 'Kimberlé Crenshaw',
                'cargo' => 'Professora de Direito',
                'instituicao' => 'Universidade de Columbia e UCLA',
                'pais' => 'Estados Unidos',
                'biografia' => 'Kimberlé Crenshaw é professora de direito e pioneira na teoria da interseccionalidade. Especialista em direitos civis e teoria crítica racial, é uma das principais acadêmicas sobre questões de raça e gênero nos Estados Unidos.',
                'foto_url' => '',
                'area_especialidade' => 'Teoria Crítica Racial, Interseccionalidade'
            )
        );
        
        foreach ($observadores as $observador) {
            $wpdb->insert(
                $wpdb->prefix . 'seminario_observadores',
                $observador
            );
        }
    }
    
    private function insert_configuracoes() {
        global $wpdb;
        
        $configuracoes = array(
            array(
                'chave' => 'evento_nome',
                'valor' => 'II Seminário Internacional Pró-Reparações: Um Projeto de Nação',
                'descricao' => 'Nome oficial do evento'
            ),
            array(
                'chave' => 'evento_data_inicio',
                'valor' => '2025-11-10',
                'descricao' => 'Data de início do evento'
            ),
            array(
                'chave' => 'evento_data_fim',
                'valor' => '2025-11-14',
                'descricao' => 'Data de término do evento'
            ),
            array(
                'chave' => 'inscricoes_abertas',
                'valor' => '1',
                'descricao' => 'Status das inscrições (1 = abertas, 0 = fechadas)'
            ),
            array(
                'chave' => 'limite_paineis_por_pessoa',
                'valor' => '3',
                'descricao' => 'Número máximo de painéis por inscrição'
            ),
            array(
                'chave' => 'email_confirmacao',
                'valor' => '1',
                'descricao' => 'Enviar email de confirmação (1 = sim, 0 = não)'
            ),
            array(
                'chave' => 'organizacao_principal',
                'valor' => 'Coletivo Minas Pró-Reparações',
                'descricao' => 'Organização principal do evento'
            )
        );
        
        foreach ($configuracoes as $config) {
            $wpdb->replace(
                $wpdb->prefix . 'seminario_configuracoes',
                $config
            );
        }
    }
    
    // Métodos CRUD para inscrições
    public function get_inscricoes($search = '', $limit = 20, $offset = 0) {
        global $wpdb;
        
        $where = '';
        if (!empty($search)) {
            $search = '%' . $wpdb->esc_like($search) . '%';
            $where = $wpdb->prepare(" WHERE nome LIKE %s OR email LIKE %s OR pais LIKE %s", $search, $search, $search);
        }
        
        $sql = "SELECT * FROM {$wpdb->prefix}seminario_inscricoes{$where} ORDER BY data_inscricao DESC LIMIT %d OFFSET %d";
        return $wpdb->get_results($wpdb->prepare($sql, $limit, $offset));
    }
    
    public function get_inscricao($id) {
        global $wpdb;
        return $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}seminario_inscricoes WHERE id = %d", $id));
    }
    
    public function create_inscricao($data) {
        global $wpdb;
        return $wpdb->insert($wpdb->prefix . 'seminario_inscricoes', $data);
    }
    
    public function update_inscricao($id, $data) {
        global $wpdb;
        return $wpdb->update($wpdb->prefix . 'seminario_inscricoes', $data, array('id' => $id));
    }
    
    public function delete_inscricao($id) {
        global $wpdb;
        return $wpdb->delete($wpdb->prefix . 'seminario_inscricoes', array('id' => $id));
    }
    
    // Métodos CRUD para painéis
    public function get_paineis() {
        global $wpdb;
        return $wpdb->get_results("SELECT * FROM {$wpdb->prefix}seminario_paineis ORDER BY data_painel, hora_inicio");
    }
    
    public function get_painel($id) {
        global $wpdb;
        return $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}seminario_paineis WHERE id = %d", $id));
    }
    
    public function create_painel($data) {
        global $wpdb;
        return $wpdb->insert($wpdb->prefix . 'seminario_paineis', $data);
    }
    
    public function update_painel($id, $data) {
        global $wpdb;
        return $wpdb->update($wpdb->prefix . 'seminario_paineis', $data, array('id' => $id));
    }
    
    public function delete_painel($id) {
        global $wpdb;
        return $wpdb->delete($wpdb->prefix . 'seminario_paineis', array('id' => $id));
    }
    
    // Métodos CRUD para conferencistas
    public function get_conferencistas() {
        global $wpdb;
        return $wpdb->get_results("SELECT * FROM {$wpdb->prefix}seminario_conferencistas ORDER BY nome");
    }
    
    public function get_conferencista($id) {
        global $wpdb;
        return $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}seminario_conferencistas WHERE id = %d", $id));
    }
    
    public function create_conferencista($data) {
        global $wpdb;
        return $wpdb->insert($wpdb->prefix . 'seminario_conferencistas', $data);
    }
    
    public function update_conferencista($id, $data) {
        global $wpdb;
        return $wpdb->update($wpdb->prefix . 'seminario_conferencistas', $data, array('id' => $id));
    }
    
    public function delete_conferencista($id) {
        global $wpdb;
        return $wpdb->delete($wpdb->prefix . 'seminario_conferencistas', array('id' => $id));
    }
    
    // Métodos CRUD para observadores
    public function get_observadores() {
        global $wpdb;
        return $wpdb->get_results("SELECT * FROM {$wpdb->prefix}seminario_observadores ORDER BY nome");
    }
    
    public function get_observador($id) {
        global $wpdb;
        return $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}seminario_observadores WHERE id = %d", $id));
    }
    
    public function create_observador($data) {
        global $wpdb;
        return $wpdb->insert($wpdb->prefix . 'seminario_observadores', $data);
    }
    
    public function update_observador($id, $data) {
        global $wpdb;
        return $wpdb->update($wpdb->prefix . 'seminario_observadores', $data, array('id' => $id));
    }
    
    public function delete_observador($id) {
        global $wpdb;
        return $wpdb->delete($wpdb->prefix . 'seminario_observadores', array('id' => $id));
    }
    
    // Métodos para configurações
    public function get_configuracao($chave) {
        global $wpdb;
        $result = $wpdb->get_var($wpdb->prepare("SELECT valor FROM {$wpdb->prefix}seminario_configuracoes WHERE chave = %s", $chave));
        return $result;
    }
    
    public function update_configuracao($chave, $valor) {
        global $wpdb;
        return $wpdb->replace($wpdb->prefix . 'seminario_configuracoes', array(
            'chave' => $chave,
            'valor' => $valor
        ));
    }
    
    // Métodos para estatísticas
    public function get_estatisticas() {
        global $wpdb;
        
        $stats = array();
        
        // Total de inscrições
        $stats['total_inscricoes'] = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}seminario_inscricoes");
        
        // Inscrições hoje
        $stats['inscricoes_hoje'] = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}seminario_inscricoes WHERE DATE(data_inscricao) = CURDATE()");
        
        // Inscrições esta semana
        $stats['inscricoes_semana'] = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}seminario_inscricoes WHERE YEARWEEK(data_inscricao) = YEARWEEK(NOW())");
        
        // País mais comum
        $stats['pais_mais_comum'] = $wpdb->get_var("SELECT pais FROM {$wpdb->prefix}seminario_inscricoes GROUP BY pais ORDER BY COUNT(*) DESC LIMIT 1");
        
        // Total de painéis
        $stats['total_paineis'] = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}seminario_paineis");
        
        // Total de conferencistas
        $stats['total_conferencistas'] = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}seminario_conferencistas");
        
        // Total de observadores
        $stats['total_observadores'] = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}seminario_observadores");
        
        return $stats;
    }
}
