<?php
// Página principal: mostra o calendário com os eventos.
// Daqui se cria, vê, edita, move e apaga eventos.

require_once 'conexao.php';
// Exige login
$usuario = exigirLogin();
// Busca só os eventos deste usuário
$sql = $pdo->prepare('SELECT id, title, color, start, end, note FROM events WHERE id_usuario = ?');
$sql->execute([$usuario]);
$eventos = [];
// Prepara cada evento para a tela
foreach ($sql as $ev) {
    // registros antigos podem ter aspas gravadas como &#39;
    foreach (['title', 'note'] as $k) $ev[$k] = html_entity_decode((string)$ev[$k], ENT_QUOTES, 'UTF-8');
    $eventos[] = $ev;
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
	<meta charset='utf-8' />
	<title>Planner Go</title>
	<?php /* Arquivos de visual */ ?>
	<link href='css/bootstrap.min.css' rel='stylesheet'>
	<link href='css/fullcalendar.min.css' rel='stylesheet' />
	<link href='css/fullcalendar.print.min.css' rel='stylesheet' media='print' />
	<link href='css/personalizado.css' rel='stylesheet' />
	<?php /* Bibliotecas do calendário e das janelas */ ?>
	<script src='js/jquery.min.js'></script>
	<script src='js/bootstrap.min.js'></script>
	<script src='js/moment.min.js'></script>
	<script src='js/fullcalendar.min.js'></script>
	<script src='locale/pt-br.js'></script>
	<script>
		// Guarda o id do evento clicado
		var chave;

		// Apaga o evento, depois de confirmar
		function delEvent() {
				if (!confirm('Apagar este evento?')) return;
				$('#apagar [name=id]').val(chave);
				$('#apagar').submit();
			}

			// salva quando o evento é arrastado ou redimensionado
			// Salva quando o evento é arrastado ou esticado
			function mover(event, delta, desfazer) {
				var f = 'DD/MM/YYYY HH:mm:ss';
				$.post('moverEvento.php', {
					csrf: '<?= token() ?>',
					id: event.id,
					start: event.start.format(f),
					end: (event.end || event.start).format(f)
				}).fail(function() {
					desfazer();
					alert('Não foi possível salvar a mudança.');
				});
			}
			$(document).ready(function() {
			// Monta o calendário
			$('#calendar').fullCalendar({
				// Botões e título do topo
				header: {
					left: 'prev,next today',
					center: 'title',
					right: 'month,agendaWeek,agendaDay'
				},
				defaultDate: moment(),
				navLinks: true, // pode clicar nos nomes do dia/semana para navegar pelas visualizações
				// Permite arrastar eventos
				editable: true,
				eventLimit: true, // permite ver varios eventos simuntaneamente 
				// Ao clicar num evento, mostra os dados
				eventClick: function(event) {
					chave = (event.id); //puxa o id do evento
					$('#visualizar #id').text(event.id);
					$('#visualizar #id').val(event.id);
					$('#visualizar #title').text(event.title);
					$('#visualizar #title').val(event.title);
					$('#visualizar #start').text(event.start.format('DD/MM/YYYY HH:mm:ss'));
					$('#visualizar #start').val(event.start.format('DD/MM/YYYY HH:mm:ss'));
					$('#visualizar #end').text((event.end || event.start).format('DD/MM/YYYY HH:mm:ss'));
					$('#visualizar #end').val((event.end || event.start).format('DD/MM/YYYY HH:mm:ss'));
					$('#visualizar #color').val(event.color);
					$('#visualizar #note').text(event.note);
					$('#visualizar #note').val(event.note);
					$('#visualizar').modal('show');
					return false;

				},

				selectable: true,
				selectHelper: true,
				// Ao selecionar um dia, abre o cadastro
				select: function(start, end) {  //cadastra a data e a hora do evento (verificar)*********************
					$('#cadastrar #start').val(moment(start).format('DD/MM/YYYY HH:mm:ss'));
					$('#cadastrar #end').val(moment(end).format('DD/MM/YYYY HH:mm:ss'));
					$('#cadastrar').modal('show');
				},

				//Pega os valores do banco de dados
				// Eventos vindos do banco
				events: <?= json_encode($eventos, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) ?>,
					eventDrop: mover,
					eventResize: mover
				});
		});

		//Mascara para o campo data e hora
		// Coloca barras e dois-pontos na data enquanto digita
		function DataHora(evento, objeto) {
			var keypress = evento.which || evento.keyCode;
			campo = eval(objeto);
			if (campo.value == '00/00/0000 00:00:00') {
				campo.value = ""
			}

			caracteres = '0123456789';
			separacao1 = '/';
			separacao2 = ' ';
			separacao3 = ':';
			conjunto1 = 2;
			conjunto2 = 5;
			conjunto3 = 10;
			conjunto4 = 13;
			conjunto5 = 16;
			if ((caracteres.search(String.fromCharCode(keypress)) != -1) && campo.value.length < (19)) {
				if (campo.value.length == conjunto1)
					campo.value = campo.value + separacao1;
				else if (campo.value.length == conjunto2)
					campo.value = campo.value + separacao1;
				else if (campo.value.length == conjunto3)
					campo.value = campo.value + separacao2;
				else if (campo.value.length == conjunto4)
					campo.value = campo.value + separacao3;
				else if (campo.value.length == conjunto5)
					campo.value = campo.value + separacao3;
			} else {
				evento.preventDefault();
			}
		}
	</script>
</head>

<body>
	<div class="container">
		<div class="page-header">
			<?php /* Botão Sair */ ?>
			<a href="sair.php" class="btn btn-default pull-right">Sair</a>
			<h1><img src="imagens/plannerGo2.png" width="15%"></h1>
		</div>
		<!--mensagens do sistema-->
		<?php
		<?php /* Mostra a mensagem do sistema uma vez */ ?>
		if (isset($_SESSION['msg'])) {
			echo $_SESSION['msg'];
			unset($_SESSION['msg']);
		}
		?>

		<?php /* Local onde o calendário aparece */ ?>
		<div id='calendar'></div>
	</div>
	<?php /* Formulário escondido usado para apagar */ ?>
	<form id="apagar" method="POST" action="apgEvento.php">
		<input type="hidden" name="csrf" value="<?= token() ?>">
		<input type="hidden" name="id">
	</form>
	<!--Visualizar-->
	<?php /* Janela com os dados do evento */ ?>
	<div class="modal fade" id="visualizar" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" data-backdrop="static">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title text-center">Dados do Evento</h4>
				</div>
				<div class="modal-body">
					<div class="visualizar">
						<dl class="dl-horizontal" >
							<dt>Nome do Evento</dt>
							<?php /* Nome */ ?>
							<dd id="title"></dd>
							<dt>Inicio do Evento</dt>
							<?php /* Início */ ?>
							<dd id="start"></dd>
							<dt>Fim do Evento</dt>
							<?php /* Fim */ ?>
							<dd id="end"></dd>
							<dt>Anotações</dt>
							<?php /* Anotações */ ?>
							<dd id="note" ></dd>
							
						</dl>
						<button class="btn btn-canc-vis btn-warning">Editar</button>
						<a href='javascript:delEvent()' name="apagarEvento" class="btn btn-danger">Apagar</a>
					</div>
					<div class="form">
						<?php /* Formulário de edição */ ?>
						<form class="form-horizontal" method="POST" action="editEvento.php">
<input type="hidden" name="csrf" value="<?= token() ?>">
							<!-- titulo do evento -->
							<div class="form-group">
								<label for="inputEmail3" class="col-sm-2 control-label">Nome</label>
								<div class="col-sm-10">
									<?php /* Campo Nome */ ?>
									<input type="text" class="form-control" name="title" id="title" placeholder="Nome do Evento" maxlength="55">
								</div>
							</div>
							
							<div class="form-group">
								<label for="inputEmail3" class="col-sm-2 control-label">Cor</label>
								<div class="col-sm-10">
									<?php /* Campo Cor, que é a categoria */ ?>
									<select name="color" class="form-control" id="color">
										<option value="">Selecione</option>
										<option style="color:#FFD700;" value="#FFD700">Financeiro</option>
										<!--amarelo-->
										<option style="color:#0071c5;" value="#0071c5">Trabalho</option>
										<!--Azul Turquesa-->
										<option style="color:#FF4500;" value="#FF4500">Afazeres domesticos</option>
										<!--Laranja-->
										<option style="color:#436EEE;" value="#436EEE">Estudos</option>
										<!--Royal Blue-->
										<option style="color:#40E0D0;" value="#40E0D0">Lazer</option>
										<!--Turquesa-->
										<option style="color:#228B22;" value="#228B22">Saude</option>
										<!--Verde-->
										<option style="color:#8B0000;" value="#8B0000">Datas comemorativas</option>
										<!--Vermelho-->
										<option style="color:#A020F0;" value="#A020F0">Todos</option>
										<!--Roxo-->
									</select>
								</div>
							</div>
							<!-- Data Inicial-->
							<div class="form-group">
								<label for="inputEmail3" class="col-sm-2 control-label">Data Inicial</label>
								<div class="col-sm-10">
									<?php /* Campo Data Inicial */ ?>
									<input type="text" class="form-control" name="start" id="start" onKeyPress="DataHora(event, this)">
								</div>
							</div>
							<!-- Data Final-->
							<div class="form-group">
								<label for="inputEmail3" class="col-sm-2 control-label">Data Final</label>
								<div class="col-sm-10">
									<?php /* Campo Data Final */ ?>
									<input type="text" class="form-control" name="end" id="end" onKeyPress="DataHora(event, this)">
								</div>
							</div>
							<!--anotações-->
							<div class="form-group">
								<label for="inputEmail3" class="col-sm-2 control-label">Anotações</label>
								<div class="col-sm-10">
									<?php /* Campo Anotações */ ?>
									<input type="textarea" class="form-control" name="note" id="note" maxlength="55" >
								</div>
							</div>
							<?php /* Id do evento, escondido */ ?>
							<input type="hidden" class="form-control" name="id" id="id"> <!--esconde o id-->
							<div class="form-group">
								<!-- botões -->
								<div class="col-sm-offset-2 col-sm-10">
									<button type="button" class="btn btn-canc-edit btn-primary">Cancelar</button>
									<?php /* Botão salvar */ ?>
									<button type="submit" class="btn btn-warning">Salvar Alterações</button>
								</div>
							</div>
						</form>


					</div>
				</div>
			</div>
		</div>
	</div>
	<!--Cadastrar-->
	<?php /* Janela de novo evento */ ?>
	<div class="modal fade" id="cadastrar" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" data-backdrop="static">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title text-center">Registar Evento</h4>
				</div>
				<div class="modal-body">
					<?php /* Formulário de cadastro do evento */ ?>
					<form class="form-horizontal" method="POST" action="cadEvento.php">
<input type="hidden" name="csrf" value="<?= token() ?>">
						<div class="form-group">
							<label for="inputEmail3" class="col-sm-2 control-label">Nome</label>
							<div class="col-sm-10">
								<?php /* Campo Nome */ ?>
								<input type="text" class="form-control" name="title" placeholder="Nome do Evento" maxlength="55">
							</div>
						</div>
						<!-- Categoria -->
						<div class="form-group">
							<label for="inputEmail3" class="col-sm-2 control-label">Categoria</label>
							<div class="col-sm-10">
								<?php /* Campo Categoria */ ?>
								<select name="color" class="form-control" id="color">
									<option value="">Selecione</option>
									<option style="color:#FFD700;" value="#FFD700">Financeiro</option>
									<!--amarelo-->
									<option style="color:#0071c5;" value="#0071c5">Trabalho</option>
									<!--Azul Turquesa-->
									<option style="color:#FF4500;" value="#FF4500">Afazeres domesticos</option>
									<!--Laranja-->
									<option style="color:#436EEE;" value="#436EEE">Estudos</option>
									<!--Royal Blue-->
									<option style="color:#40E0D0;" value="#40E0D0">Lazer</option>
									<!--Turquesa-->
									<option style="color:#228B22;" value="#228B22">Saude</option>
									<!--Verde-->
									<option style="color:#8B0000;" value="#8B0000">Datas comemorativas</option>
									<!--Vermelho-->
									<option style="color:#A020F0;" value="#A020F0">Todos</option>
									<!--Roxo-->
								</select>
							</div>
						</div>
						<!-- Data Inicial-->
						<div class="form-group">
							<label for="inputEmail3" class="col-sm-2 control-label">Data Inicial</label>
							<div class="col-sm-10">
								<?php /* Campo Data Inicial */ ?>
								<input type="text" class="form-control" name="start" id="start" onKeyPress="DataHora(event, this)">
							</div>
						</div>
						<!-- Data final-->
						<div class="form-group">
							<label for="inputEmail3" class="col-sm-2 control-label">Data Final</label>
							<div class="col-sm-10">
								<?php /* Campo Data Final */ ?>
								<input type="text" class="form-control" name="end" id="end" onKeyPress="DataHora(event, this)">
							</div>
						</div>
						<!--Anotações-->
						<div class="form-group">
								<label for="inputEmail3" class="col-sm-2 control-label">Anotações</label>
								<div class="col-sm-10">
									<?php /* Campo Anotações */ ?>
									<input type="textarea" class="form-control" name="note" id="note" maxlength="55">
								</div>
							</div>
						<div class="form-group">
							<div class="col-sm-offset-2 col-sm-10">
								<?php /* Botão Cadastrar */ ?>
								<button type="submit" class="btn btn-success">Cadastrar</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>

	<script>
		// Fazer sumir os botoes depois de clicados
		// Alterna entre ver e editar
		$('.btn-canc-vis').on("click", function() {
			$('.form').slideToggle();
			$('.visualizar').slideToggle();
		});
		$('.btn-canc-edit').on("click", function() {
			$('.visualizar').slideToggle();
			$('.form').slideToggle();
		});
	</script>
</body>

</html>