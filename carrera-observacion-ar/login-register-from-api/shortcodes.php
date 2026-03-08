<?php

add_shortcode("ranking_user_consult", "ranking_user_funct_consult");
function ranking_user_funct_consult($atts)
{
	extract(shortcode_atts(array(
                'id' => ''
       ), $atts));
	global $ro_login_register;
	$user_id = get_current_user_id();
	$user_info = get_userdata($user_id);
	ob_start();
	if(empty($id))
	{


		$ranking =$ro_login_register->get_ranking_user_2($user_id);
		$ranking2 = $ro_login_register->get_ranking_user($user_id);
	}else{
		$ranking =$ro_login_register->get_ranking_user_2($id);
		$ranking2 = $ro_login_register->get_ranking_user($id);
	}
	//$valor=myfunction('utopia2');
	//echo "valor".$valor;
	if(is_user_logged_in())
	{

	
		if(!empty($ranking))
		{
			//  print_r($ranking);

			?>
		<div > 
			<?php
					for( $i=0; $i<sizeof($ranking2); $i++ )
					{
					
					
						$userInTable3 = $ranking2[$i];
						//$user = get_user_by('id', ($userInTable->user_id));
						$Bicoins2 = 0;

						foreach ($userInTable3 as $key => $value) {
							# code...
							$Bicoins2=$value;

							//echo '<td class="value_user">'.$key." va ".$value.'</td>';

							
							

						}
						echo '			<h2><img class="logo_ranking" src="https://carreratdabs.com/wp-content/uploads/2022/05/ready-plastic-one-logo-ranking-tdabs-hunter-22.png" alt="" /></h2>
<h2 class="Bicoins">Mi puntaje total: '.$Bicoins2.'</h2>';
						

						
						
					}
					?>
			<table id="guardianes">
			<tr>
				<th class="id">Fecha de juego</th>
				<th class="id">Hora de juego</th>
				<th class="name_player">Nombre del jugador</th>	
				<th class="score">Correo</th>
				<th class="score">Pais</th>			
				<th class="name_player">Juego</th>
				<th class="score">Puntaje</th>
				<!--<th class="score">Correo</th>
				<th class="score">Pais</th>-->
			</tr>
					<?php
		       				
					$array2 = array();
				   
					for( $i=0; $i<sizeof($ranking); $i++ )
					{
					
					
						$userInTable = $ranking[$i];
						//$user = get_user_by('id', ($userInTable->user_id));
						$Bicoins = 0;
						$num = $i+1;
						foreach ($userInTable as $key => $value) {
							# code...
							
							if($key=='played_day'){
								$fecha = date('Y-m-d',strtotime($value));
								$hora = date('H:i:s',strtotime($value));
								echo '<td class="value_user">'.$fecha.'</td>';
								echo '<td class="value_user">'.$hora .'</td>';

							}else{
		
								if($key=='serie'){
									$valoresjuego=myfunction($value);	
									echo '<td class="value_user">'.$valoresjuego.'</td>';
								}else{
									echo '<td class="value_user">'.$value.'</td>';
								}
					
							}

						}
						?>

						
						</tr>
					
						<?php
					
					}
					?>
					</table>
				
		</div>
		<?php
		}
		else
		{
			?>
			<span class="emptyms">Aún no tengo puntos</span>
			<?php
		}
	}else{
		echo "no esta logueado";
	}
	return ob_get_clean();
	
}
function myfunction($value)
{

	
	switch ($value) {
	  case "utopia1":
	    $nombrejuego = "Acertijo 1";
	    break;
	  case "utopia2":
	    $nombrejuego = "Acertijo 2";
	    break;
	  case "moneyHeist1":
	    $nombrejuego = "Acertijo 3";
	    break;
	  case "moneyHeist2":
	    $nombrejuego = "Acertijo 4";
	    break;
	  case "squidGame1":
	    $nombrejuego = "Acertijo 5";
	    break;
	  case "squidGame2":
	    $nombrejuego = "Acertijo 6";
	    break;
	   case "suits1":
	    $nombrejuego = "Acertijo 7";
	    break;
	   case "suits2":
	    $nombrejuego = "Acertijo 8";
	    break;
	   case "gameThrones1":
	    $nombrejuego = "Acertijo 9";
	    break;
	   case "gameThrones2":
	     $nombrejuego = "Acertijo 10";
	      break;
	    default:
   		  $nombrejuego = $value;
	  
	}
	return $nombrejuego;
}

add_shortcode('ranking_game_all', 'ranking_game_function');

function ranking_game_function($atts)
{
	extract(shortcode_atts(array(
                'full' => 'false',
                'top_10'=> 'false'
       ), $atts));
	global $ro_login_register;
	ob_start();
	if($top_10=='true'){
		$ranking = $ro_login_register->get_top_10();
		//$titulo='<h2><img class="logo_ranking" src="https://carreratdabs.com/wp-content/uploads/2022/05/ready-plastic-one-logo-top-ranking-tdabs-hunter-22.png" alt="" /></h2>';
	}else{
		$ranking = $ro_login_register->get_all_game();
		//$titulo='<h2><img class="logo_ranking" src="https://carreratdabs.com/wp-content/uploads/2022/05/ready-plastic-one-logo-ranking-tdabs-hunter-22.png" alt="" /></h2>';
	}
	
	/*$juegos_name = $ro_login_register->get_games();
	for( $i=0; $i<sizeof($juegos_name); $i++ )
	{			
		$userInTable = $juegos_name[$i];
		$fecha = 0;
		foreach ($userInTable as $key => $value) {
			# code...
			$fecha = $value;
		}
			 echo "mm".$fecha; 
	}*/
				
			

	//print_r($juegos_name);
	$ranking2 = $ro_login_register->get_all_game2();
	if(!empty($ranking))
	{
		//print_r($ranking2);
		  

		?>
		
	<script>

	function downloadCSV(csv, filename) {
	   
	    var downloadLink;

	    // CSV file
	    csvFile = new Blob([csv], {type: 'text/csv;charset=utf-8'});

	    // Download link
	    downloadLink = document.createElement("a");

	    // File name
	    downloadLink.download = filename;

	    // Create a link to the file
	    downloadLink.href = window.URL.createObjectURL(csvFile);

	    // Hide download link
	    downloadLink.style.display = "none";

	    // Add the link to DOM
	    document.body.appendChild(downloadLink);

	    // Click download link
	    downloadLink.click();
	}
	function exportU(filename) {
	    var csv = [];
	    
	    var rows = document.getElementById("guardianes").querySelectorAll("table tr");
	    
	    for (var i = 0; i < rows.length; i++) {
	        var row = [], cols = rows[i].querySelectorAll("th, td");
	        
	        for (var j = 0; j < cols.length; j++) 
	            row.push(cols[j].innerText);
	        
	        csv.push(row.join(";"));        
	    }

	    // Download CSV file
	downloadCSV(csv.join("\n"), filename);
	}

	</script>
	<div style="max-width: 100%;  "> 
		
		<table id="usuarios" border="2">
			
			<?php  //echo $titulo;
			 if($full!='false'){ ?>
	<!--<button onclick="exportU('Usuarios.csv')">Descargar Excel</button>-->
<?php } ?>
		<tr>
                <th class="id">#</th>
                <th class="name_player">Name</th>
                <th class="name_player mail">E-mail</th>
                <th class="pista num_1">1</th>
                <th class="pista num_2">2</th>
                <th class="pista num_3">3</th>
                <th class="pista">4</th>
                <th class="pista">5</th>
                <th class="pista">6</th>
                <th class="pista">7</th>
                <th class="pista">8</th>
                <th class="score">Total</th>
            </tr>
				<?php
	       				$num=0;
				$array2 = array();
				$series = ['utopia1','utopia2','moneyHeist1', 'moneyHeist2', 'squidGame1', 'squidGame2', 'suits1','suits2','gameThrones1', 'gameThrones2'];
			
				for( $i=0; $i<sizeof($ranking2); $i++ ){
					$userInTable = $ranking2[$i];
					$array2[$userInTable->user_mail.$userInTable->serie] = $userInTable->user_score;
					//print_r($array2[$userInTable->user_mail.$userInTable->game_name] = $userInTable->user_score);
					
				}
				for( $i=0; $i<sizeof($ranking); $i++ )
				{
				
					
					$userInTable = $ranking[$i];
					//$user = get_user_by('id', ($userInTable->user_id));
					$Bicoins = 0;
					
					foreach ($userInTable as $key => $value) {
						# code...
						$Total = $value;
					}
					
					
							$sumaPuntajes=[];
					$num=$num+1;
					?>	
					<tr><td class="num"><?php echo $num; ?></td>
						<td class="name_player"><?php 
						if(empty(trim($userInTable->user_name))){
							$email = $userInTable->user_mail;
							$partesEmail = explode('@', $email);
							echo $partesEmail[0];
						}else{
							echo $userInTable->user_name;
						}
						 
						 ?></td>
						<td class="name_player mail"><?php echo $userInTable->user_mail;?></td>
						<?php 
						for( $s=0; $s<sizeof($series); $s++ )
						{

							//echo "dentrofor".$series[$s];
							if(empty($array2[$userInTable->user_mail.$series[$s]]) or $array2[$userInTable->user_mail.$series[$s]]=='' ){
								$puntaje1=0;
							}else{
								$puntaje1= $array2[$userInTable->user_mail.$series[$s]];
							}
							array_push($sumaPuntajes,$puntaje1);

						}
						//print_r($series);
						//print_r($sumaPuntajes);
						/*if(empty($array2[$userInTable->user_mail."Utopia1"])){
							$puntaje1=0;
						}else{
								$puntaje1= $array2[$userInTable->user_mail."Utopia1"];
						}
						if(empty($array2[$userInTable->user_mail."Utopia2"])){
							$puntajeG2=0;
						}else{
								$puntajeG2= $array2[$userInTable->user_mail."Utopia2"];
						}
						$verdadPuntaje1 =$puntaje1+$puntajeG2;
						echo " ss".$verdadPuntaje1;


						if(empty($array2[$userInTable->user_mail."MoneyHeist1"])){
							$puntaje2=0;
						}else{
								$puntaje2= $array2[$userInTable->user_mail."MoneyHeist1"];
						}
						if(empty($array2[$userInTable->user_mail."SquidGame1"])){
							$puntaje3=0;
						}else{
								$puntaje3= $array2[$userInTable->user_mail."SquidGame1"];
						}
						if(empty($array2[$userInTable->user_mail."Suits1"])){
							$puntaje4=0;
						}else{
								$puntaje4= $array2[$userInTable->user_mail."Suits1"];
						}
						if(empty($array2[$userInTable->user_mail."Suits2"])){
							$puntajeG4=0;
						}else{
							$puntajeG4= $array2[$userInTable->user_mail."Suits2"];
						}
						$verdadPuntaje2=$puntaje4+$puntajeG4;
						echo " ss".$verdadPuntaje2;


						if(empty($array2[$userInTable->user_mail."GameThrones1"])){
							$puntaje5=0;
						}else{
								$puntaje5= $array2[$userInTable->user_mail."GameThrones1"];
						}*/
						//echo$array2[$userInTable->user_mail."JuegoCalamar1"];

						$sumaPuntaje1=$sumaPuntajes[0]+$sumaPuntajes[1];
						$sumaPuntaje2=$sumaPuntajes[2]+$sumaPuntajes[3];
						$sumaPuntaje3=$sumaPuntajes[4]+$sumaPuntajes[5];
						$sumaPuntaje4=$sumaPuntajes[6]+$sumaPuntajes[7];
						$sumaPuntaje5=$sumaPuntajes[8]+$sumaPuntajes[9];
						?>
						
				

						<td class="pista num_1"><?php echo $sumaPuntajes[0];?></td><!--Juego 1-->
						<td class="pista num_2"><?php echo $sumaPuntajes[1];?></td><!--Juego 2-->
						<td class="pista num_3"><?php echo $sumaPuntajes[2];?></td>
						<td class="value_user"><?php echo $sumaPuntajes[3];?></td>
						<td class="value_user"><?php echo $sumaPuntajes[4];?></td>
						<td class="value_user"><?php echo $sumaPuntajes[5];?></td>
						<td class="value_user"><?php echo $sumaPuntajes[6];?></td>
						<td class="value_user"><?php echo $sumaPuntajes[7];?></td>
						<td class="value_score <?php if($num<=3) echo 'totalPositions';?>"><?php echo $Total; ?> </td>
					</tr>
					<?php
				
			}
			
				?>
			</table>

						<!--<td class="value_user"><?php// echo returnScoreOrZero($array2[$userInTable->cc."buscaparejas"]);?></td>-Juego 10-->
	</div>
		<?php
	}

	else
	{
		?>
		<span class="no_hay_participantes">No hay participantes por el momento.</span>
		<?php
	}
	return ob_get_clean();
}