<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; 
}

class Elementor_Meu_Acordeon_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'meu_acordeon';
	}

	public function get_title() {
		return 'Acordeon Expansível';
	}

	public function get_icon() {
		return 'eicon-carousel';
	}

	public function get_categories() {
		return [ 'general' ];
	}

	public function get_script_depends() {
		return [ 'meu-acordeon-js' ];
	}

	public function get_style_depends() {
		return [ 'meu-acordeon-css' ];
	}

	protected function register_controls() {

		// --- ABA CONTEÚDO ---
		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Slides', 'textdomain' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'list_title',
			[
				'label' => esc_html__( 'Título', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Título do Slide', 'textdomain' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'list_description',
			[
				'label' => esc_html__( 'Descrição', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Sua descrição aqui...', 'textdomain' ),
			]
		);

		// --- IMAGENS (ÍCONES) ---
		$repeater->add_control(
			'list_image',
			[
				'label' => esc_html__( 'Ícone (Normal)', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

		$repeater->add_control(
			'list_image_hover',
			[
				'label' => esc_html__( 'Ícone (Hover - Amarelo)', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
			]
		);

		$this->add_control(
			'list',
			[
				'label' => esc_html__( 'Itens do Carrossel', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'list_title' => 'Gestão de Comissões',
						'list_description' => 'Descrição do primeiro item.',
					],
				],
				'title_field' => '{{{ list_title }}}',
			]
		);

		$this->end_controls_section();

		// --- ABA ESTILO ---
		$this->start_controls_section(
			'style_section',
			[
				'label' => esc_html__( 'Estilo Geral', 'textdomain' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->start_controls_tabs( 'style_tabs' );

		// TAB NORMAL
		$this->start_controls_tab(
			'style_normal_tab',
			[ 'label' => esc_html__( 'Normal', 'textdomain' ) ]
		);

			// Fundo Normal (Agora usa o controle completo de Background)
			$this->add_group_control(
				\Elementor\Group_Control_Background::get_type(),
				[
					'name' => 'card_background_normal',
					'types' => [ 'classic', 'gradient' ],
					'selector' => '{{WRAPPER}} .acordeon-item',
					'fields_options' => [
						'background' => [ 'default' => 'classic' ],
						'color' => [ 'default' => '#000000' ],
					],
				]
			);

			$this->add_group_control(
				\Elementor\Group_Control_Border::get_type(),
				[ 'name' => 'border', 'selector' => '{{WRAPPER}} .acordeon-item' ]
			);

			$this->add_control(
				'border_radius',
				[
					'label' => esc_html__( 'Arredondamento', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%' ],
					'selectors' => [ '{{WRAPPER}} .acordeon-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
					'default' => [ 'top' => 12, 'right' => 12, 'bottom' => 12, 'left' => 12, 'unit' => 'px' ],
				]
			);

		$this->end_controls_tab();

		// TAB HOVER
		$this->start_controls_tab(
			'style_hover_tab',
			[ 'label' => esc_html__( 'Hover', 'textdomain' ) ]
		);
			
			// Fundo Hover (Controle Padrão do Elementor)
			$this->add_group_control(
				\Elementor\Group_Control_Background::get_type(),
				[
					'name' => 'card_background_hover',
					'types' => [ 'classic', 'gradient' ],
					'selector' => '{{WRAPPER}} .acordeon-item:hover',
				]
			);
			
			// Controle Extra: Sobreposição Escura (Overlay)
			// Isso garante que o texto fique legível sobre a imagem
			$this->add_control(
				'hover_overlay_color',
				[
					'label' => esc_html__( 'Cor de Sobreposição (Overlay)', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::COLOR,
					'default' => 'rgba(0, 0, 0, 0.7)',
					'selectors' => [
						'{{WRAPPER}} .acordeon-item::before' => 'background-color: {{VALUE}}',
					],
					'condition' => [
						'hover_overlay_switch' => 'yes',
					],
				]
			);
			
			$this->add_control(
				'hover_overlay_switch',
				[
					'label' => esc_html__( 'Ativar Sobreposição Escura?', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SWITCHER,
					'default' => 'yes',
					'description' => 'Adiciona uma camada escura entre a imagem e o texto para melhorar a leitura.',
				]
			);

			$this->add_control(
				'border_color_hover',
				[
					'label' => esc_html__( 'Cor da Borda (Hover)', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::COLOR,
					'selectors' => [ '{{WRAPPER}} .acordeon-item:hover' => 'border-color: {{VALUE}} !important;' ],
					'default' => '#FFCC00',
				]
			);

		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		// --- SEÇÃO TIPOGRAFIA ---
		$this->start_controls_section(
			'typography_section',
			[ 'label' => esc_html__( 'Tipografia', 'textdomain' ), 'tab' => \Elementor\Controls_Manager::TAB_STYLE ]
		);
			// Título
			$this->add_control('title_options', [ 'label' => esc_html__( 'Título', 'textdomain' ), 'type' => \Elementor\Controls_Manager::HEADING, 'separator' => 'before' ]);
			$this->add_control('title_color', [ 'label' => esc_html__( 'Cor', 'textdomain' ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .acordeon-item h3' => 'color: {{VALUE}}' ], 'default' => '#ffffff' ]);
			$this->add_control('title_hover_color', [ 'label' => esc_html__( 'Cor no Hover', 'textdomain' ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .acordeon-item:hover h3' => 'color: {{VALUE}} !important' ], 'default' => '#FFCC00' ]);
			$this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [ 'name' => 'title_typography', 'selector' => '{{WRAPPER}} .acordeon-item h3' ]);
			
			// Descrição
			$this->add_control('desc_options', [ 'label' => esc_html__( 'Descrição', 'textdomain' ), 'type' => \Elementor\Controls_Manager::HEADING, 'separator' => 'before' ]);
			$this->add_control('desc_color', [ 'label' => esc_html__( 'Cor', 'textdomain' ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .acordeon-desc p' => 'color: {{VALUE}}' ], 'default' => '#cccccc' ]);
			$this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [ 'name' => 'desc_typography', 'selector' => '{{WRAPPER}} .acordeon-desc p' ]);
		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		if ( empty( $settings['list'] ) ) {
			return;
		}
		?>
		<div class="acordeon-container">
			<?php foreach ( $settings['list'] as $item ) : ?>
				<div class="acordeon-item elementor-repeater-item-<?php echo esc_attr( $item['_id'] ); ?>">
					<div class="acordeon-content-wrapper">
						<div class="acordeon-icon-wrapper">
							<?php if ( ! empty( $item['list_image']['url'] ) ) : ?>
								<img class="icon-normal" src="<?php echo esc_url( $item['list_image']['url'] ); ?>" alt="<?php echo esc_attr( $item['list_title'] ); ?>">
							<?php endif; ?>

							<?php if ( ! empty( $item['list_image_hover']['url'] ) ) : ?>
								<img class="icon-hover" src="<?php echo esc_url( $item['list_image_hover']['url'] ); ?>" alt="<?php echo esc_attr( $item['list_title'] ); ?> - Hover">
							<?php endif; ?>
						</div>

						<h3><?php echo esc_html( $item['list_title'] ); ?></h3>

						<div class="acordeon-desc">
							<p><?php echo esc_html( $item['list_description'] ); ?></p>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}