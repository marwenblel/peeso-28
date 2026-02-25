<?php





$referent = $info['referent'];
$notes = $info['notes'];

$total = $info['total'];
$evaluation = $info['evaluation'];


?>

<div>
			<div style="text-align:center">
				<table cellspacing="0" cellpadding="0" style="width:571.7pt; margin-right:auto; margin-left:auto; border-collapse:collapse">
					<tr style="height:17.5pt">
						<td colspan="2" rowspan="3" style="width:87.15pt; border-style:solid; border-width:1.5pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:middle; background-color:#dddddd">
							<p style="margin-top:0pt; margin-bottom:0pt; text-align:center; font-size:14pt">
								<a name="OLE_LINK1"><strong><span style="font-family:Arial; ">IQUAT</span></strong><span style="font-family:Arial">&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0; </span></a>
							</p>
						</td>
						<td colspan="4" rowspan="2" style="width:410.55pt; border-style:solid; border-width:1.5pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:middle; background-color:#dddddd">
							<p style="margin-top:0pt; margin-bottom:0pt; text-align:center; font-size:13pt">
								<strong><span style="font-family:Arial; ">FICHE D’EVALUATION D’UN ORGANISME DE FORMATION / FORMATEUR INDEPENDANT</span></strong>
							</p>
						</td>
						<td style="width:40.1pt; border-style:solid; border-width:1.5pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:middle; background-color:#dddddd">
							<h4 style="margin-top:0pt; margin-bottom:0pt; page-break-after:avoid; font-size:10pt">
								<span style="font-family:Calibri; font-weight:normal">Réf.</span><span style="font-family:Calibri; font-weight:normal"><?=$referent['nom']?> <?=$referent['prenom']?></span><span style="font-family:Calibri; font-weight:normal">:</span><span style="font-family:Calibri; font-weight:normal">&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0; </span><span style="font-family:Calibri; font-weight:normal">IE</span><span style="font-family:Calibri; font-weight:normal">&#xa0;</span><span style="font-family:Calibri; font-weight:normal">:</span>
							</h4>
						</td>
					</tr>
					<tr style="height:11.65pt">
						<td style="width:40.1pt; border-style:solid; border-width:1.5pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:middle; background-color:#dddddd">
							<p style="margin-top:0pt; margin-bottom:0pt; font-size:10pt">
								<span style="font-family:Calibri">Date</span><span style="font-family:Calibri"><?=date('Y-m-d')?></span><span style="font-family:Calibri">:</span>
							</p>
						</td>
					</tr>
					<tr style="height:11.6pt">
						<td colspan="4" style="width:410.55pt; border-style:solid; border-width:1.5pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:middle; background-color:#dddddd">
							<p style="margin-top:0pt; margin-bottom:0pt; text-align:center; font-size:12pt">
								<strong><span style="font-family:Calibri; ">Année</span></strong><strong><span style="font-family:Calibri; ">&#xa0;</span></strong><strong><span style="font-family:Calibri; ">:</span></strong><span style="font-family:Calibri"> …………………………………….</span>
							</p>
						</td>
						<td style="width:40.1pt; border-style:solid; border-width:1.5pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:middle; background-color:#dddddd">
							<p style="margin-top:3pt; margin-bottom:3pt; font-size:10pt">
								<span style="font-family:Calibri">Page</span><span style="font-family:Calibri">&#xa0;</span><span style="font-family:Calibri">: …./……</span>
							</p>
						</td>
					</tr>
					<tr style="height:11.6pt">
						<td colspan="7" style="width:559.4pt; border-style:solid; border-width:1.5pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:middle; background-color:#deeaf6">
							<p style="margin-top:6pt; margin-left:20.25pt; margin-bottom:3pt; text-indent:-18pt; text-align:center; font-size:12pt">
								<strong><span style="font-family:Calibri; font-size:14pt; ">1-</span></strong><span style="width:6.62pt; font:7pt 'Times New Roman'; display:inline-block">&#xa0;&#xa0;&#xa0;&#xa0; </span><strong><span style="font-family:Calibri; ">Informations générales</span></strong>
							</p>
						</td>
					</tr>
					<tr style="height:11.6pt">
						<td colspan="7" style="width:559.4pt; border-style:solid; border-width:1.5pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:middle; background-color:#ffffff">
							<p style="margin-top:3pt; margin-bottom:3pt; font-size:11pt">
								<span style="font-family:Calibri">Organisme /Formateur indépendant</span><span style="font-family:Calibri">&#xa0;</span><span style="font-family:Calibri">:</span><span style="font-family:Calibri">&#xa0; </span><span style="font-family:Calibri; font-size:7pt"><?=$referent['nom']?> <?=$referent['prenom']?></span><span style="font-family:Calibri">&#xa0; </span><span style="font-family:Calibri">Responsable de formation : </span><span style="font-family:Calibri; font-size:7pt">Responsable</span>
							</p>
							<p style="margin-top:3pt; margin-bottom:3pt; font-size:11pt">
								<span style="font-family:Calibri">Domaine(s) de spécialisation : </span><span style="font-family:Calibri; font-size:8pt">....<?=$referent['domaines']?>.……………..………..………</span>
							</p>
							<p style="margin-top:6pt; margin-bottom:3pt; font-size:11pt">
								<span style="font-family:Calibri">Responsable d’évaluation :</span><span style="font-family:Calibri; font-size:10pt"> </span><span style="font-family:Calibri; font-size:7pt">Responsable........................................................ </span><span style="font-family:Calibri">Date de l’évaluation</span><span style="font-family:Calibri">&#xa0;</span><span style="font-family:Calibri">:</span><span style="font-family:Calibri; font-size:7pt"> 
									<?php
										if($evaluation['date_evaluation']){
											echo $evaluation['date_evaluation'];
										}
										else{
											echo date('Y-m-d');
											
										}
									?>
								</span>
							</p>
							<p style="margin-top:6pt; margin-bottom:3pt; font-size:11pt">
								<span style="font-family:Calibri">Membres de l’équipe d’évaluation</span><span style="font-family:Calibri">&#xa0;</span><span style="font-family:Calibri">: </span><span style="font-family:Calibri; font-size:7pt">………………………………………………………………………………………………………………………….……………………………………………………………………………………</span><span style="font-family:Calibri; font-size:7pt">&#xa0; </span>
							</p>
							<p style="margin-top:3pt; margin-bottom:3pt; font-size:9pt">
								<span style="font-family:Calibri">………………………………………………………………………………………………………………………………………………………………………………………………………………………………………</span>
							</p>
						</td>
					</tr>
					<tr style="height:11.6pt">
						<td colspan="7" style="width:559.4pt; border-style:solid; border-width:1.5pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:middle; background-color:#deeaf6">
							<p style="margin-top:6pt; margin-left:20.1pt; margin-bottom:3pt; text-indent:-17.85pt; text-align:center; font-size:12pt">
								<strong><span style="font-family:Calibri; ">2-</span></strong><span style="width:8.09pt; font:7pt 'Times New Roman'; display:inline-block">&#xa0;&#xa0;&#xa0;&#xa0;&#xa0; </span><a name="_Hlk158065098"><strong><span style="font-family:Calibri; ">Evaluation des performances de l’organisme de formation / Formateur indépendant</span></strong></a>
							</p>
						</td>
					</tr>
					<tr style="height:11.6pt">
						<td style="width:21.7pt; border-style:solid; border-width:1.5pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:middle; background-color:#deeaf6">
							<p style="margin-top:0pt; margin-bottom:3pt; text-align:center; font-size:12pt">
								<strong><span style="font-family:Calibri; text-transform:uppercase">N°</span></strong>
							</p>
						</td>
						<td colspan="2" style="width:326.9pt; border-style:solid; border-width:1.5pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:middle; background-color:#deeaf6">
							<p style="margin-top:0pt; margin-bottom:3pt; text-align:center; font-size:12pt">
								<strong><span style="font-family:Calibri; ">Critères d’évaluation</span></strong>
							</p>
						</td>
						<td style="width:66.9pt; border-style:solid; border-width:1.5pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:middle; background-color:#deeaf6">
							<p style="margin-top:0pt; margin-bottom:3pt; text-align:center; font-size:12pt">
								<strong><span style="font-family:Calibri; ">Coefficient de pondération</span></strong>
							</p>
						</td>
						<td style="width:52.4pt; border-style:solid; border-width:1.5pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:middle; background-color:#deeaf6">
							<p style="margin-top:0pt; margin-bottom:3pt; text-align:center; font-size:12pt">
								<strong><span style="font-family:Calibri; ">Note attribuée* </span></strong>
							</p>
						</td>
						<td colspan="2" style="width:48.3pt; border-style:solid; border-width:1.5pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:middle; background-color:#deeaf6">
							<p style="margin-top:0pt; margin-bottom:3pt; text-align:center; font-size:12pt">
								<strong><span style="font-family:Calibri; ">Note pondérée</span></strong>
							</p>
						</td>
					</tr>
					<?php
					$x=0;
					foreach( $notes as $note){
						$x++;
					?>
					<tr style="height:11.6pt">
						<td style="width:21.7pt; border-style:solid; border-width:1.5pt 1.5pt 1pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:middle">
							<p style="margin-top:6pt; margin-bottom:3pt; text-align:center; font-size:11pt">
								<span style="font-family:Calibri"><?=$x?></span>
							</p>
						</td>
						<td colspan="2" style="width:326.9pt; border-style:solid; border-width:1.5pt 1.5pt 1pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:top">
							<p style="margin-top:6pt; margin-bottom:3pt; font-size:11pt">
								<span style="font-family:Calibri"><?=$note['critere']?></span>
							</p>
						</td>
						<td style="width:66.9pt; border-style:solid; border-width:1.5pt 1.5pt 1pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:middle">
							<p style="margin-top:6pt; margin-bottom:3pt; text-align:center; font-size:11pt">
								<span style="font-family:Calibri"><?=$note['coeff']?>%</span>
							</p>
						</td>
						<td style="width:52.4pt; border-style:solid; border-width:1.5pt 1.5pt 1pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:top">
							<p style="margin-top:6pt; margin-bottom:3pt; font-size:11pt">
								<strong><span style="font-family:Calibri; "><?=$note['note']?></span></strong>
							</p>
						</td>
						<td colspan="2" style="width:48.3pt; border-style:solid; border-width:1.5pt 1.5pt 1pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:middle">
							<p style="margin-top:6pt; margin-bottom:3pt; font-size:11pt">
								<strong><span style="font-family:Calibri; "><?=$note['note']?></span></strong>
							</p>
						</td>
					</tr>
					<?php
					}
					?>
					<tr style="height:11.6pt">
						<td colspan="3" style="width:359.4pt; border-style:solid; border-width:1pt 1.5pt 1.5pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:middle; background-color:#ffffff">
							<p style="margin-top:6pt; margin-bottom:3pt; text-align:right; font-size:14pt">
								<strong><span style="font-family:Calibri; ">TOTAL</span></strong>
							</p>
						</td>
						<td style="width:66.9pt; border-style:solid; border-width:1pt 1.5pt 1.5pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:middle; background-color:#ffffff">
							<p style="margin-top:6pt; margin-bottom:3pt; text-align:center; font-size:11pt">
								<span style="font-family:Calibri">100%</span>
							</p>
						</td>
						<td style="width:52.4pt; border-style:solid; border-width:1pt 1.5pt 1.5pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:middle; background-color:#d9d9d9">
							<p style="margin-top:6pt; margin-bottom:3pt; font-size:11pt">
								<strong><span style="font-family:Calibri; ">&#xa0;</span></strong>
							</p>
						</td>
						<td colspan="2" style="width:48.3pt; border-style:solid; border-width:1pt 1.5pt 1.5pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:middle; background-color:#ffffff">
							<p style="margin-top:6pt; margin-bottom:3pt; font-size:11pt">
								<strong><span style="font-family:Calibri; "><?=$total?></span></strong>
							</p>
						</td>
					</tr>
					<tr style="height:11.6pt">
						<td colspan="7" style="width:559.4pt; border-style:solid; border-width:1.5pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:middle; background-color:#deeaf6">
							<p style="margin-top:6pt; margin-left:20.1pt; margin-bottom:3pt; text-indent:-17.85pt; text-align:center; font-size:12pt">
								<strong><span style="font-family:Calibri; ">3-</span></strong><span style="width:8.09pt; font:7pt 'Times New Roman'; display:inline-block">&#xa0;&#xa0;&#xa0;&#xa0;&#xa0; </span><strong><span style="font-family:Calibri; ">Décisions / Actions</span></strong>
							</p>
						</td>
					</tr>
					<tr style="height:11.6pt">
						<td colspan="7" style="width:559.4pt; border-style:solid; border-width:1.5pt; padding-right:4.65pt; padding-left:4.65pt; vertical-align:middle">
							<p style="margin-top:6pt; margin-left:20.1pt; margin-bottom:3pt; text-align:center; font-size:6pt">
								<strong><span style="font-family:Calibri; text-transform:uppercase">&#xa0;</span></strong>
							</p>
							<div style="text-align:center">
								<table cellspacing="0" cellpadding="0" style="width:472.55pt; margin-right:auto; margin-left:auto; border:0.75pt solid #000000; border-collapse:collapse">
									<tr>
										<td style="width:17.55pt; border-right-style:solid; border-right-width:0.75pt; border-bottom-style:solid; border-bottom-width:0.75pt; padding-right:5.03pt; padding-left:5.03pt; vertical-align:middle">
											<p style="margin-top:0pt; margin-bottom:0pt; text-align:center; line-height:16pt">
												<strong><span style="font-family:Wingdings; font-size:12pt; ">
													<?php
															if($evaluation['agrement']){
																?>
																x
													<?php
															}
													?>

												</span></strong>
											</p>
										</td>
										<td style="width:432.65pt; border-left-style:solid; border-left-width:0.75pt; border-bottom-style:solid; border-bottom-width:0.75pt; padding-right:5.03pt; padding-left:5.03pt; vertical-align:middle">
											<p style="margin-top:3pt; margin-bottom:3pt; line-height:16pt">
												<span style="font-family:Calibri; font-size:12pt">Agrément d’un nouvel organisme de formation / Formateur indépendant et intégration dans la liste des organismes de formation et Formateurs indépendants agréés</span>
											</p>
										</td>
									</tr>
									<tr>
										<td style="width:17.55pt; border-top-style:solid; border-top-width:0.75pt; border-right-style:solid; border-right-width:0.75pt; border-bottom-style:solid; border-bottom-width:0.75pt; padding-right:5.03pt; padding-left:5.03pt; vertical-align:middle">
											<p style="margin-top:0pt; margin-bottom:0pt; text-align:center; line-height:16pt">
												<strong><span style="font-family:Wingdings; font-size:12pt; ">
												<?php
															if($evaluation['refus_1']){
																?>
														x
													<?php
															}
													?>

												</span></strong>
											</p>
										</td>
										<td style="width:432.65pt; border-top-style:solid; border-top-width:0.75pt; border-left-style:solid; border-left-width:0.75pt; border-bottom-style:solid; border-bottom-width:0.75pt; padding-right:5.03pt; padding-left:5.03pt; vertical-align:middle">
											<p style="margin-top:3pt; margin-bottom:3pt; line-height:16pt">
												<span style="font-family:Calibri; font-size:12pt">Refus de l’agrément d’un nouvel organisme de formation</span>
											</p>
										</td>
									</tr>
									<tr>
										<td style="width:17.55pt; border-top-style:solid; border-top-width:0.75pt; border-right-style:solid; border-right-width:0.75pt; border-bottom-style:solid; border-bottom-width:0.75pt; padding-right:5.03pt; padding-left:5.03pt; vertical-align:middle">
											<p style="margin-top:0pt; margin-bottom:0pt; text-align:center; line-height:16pt">
												<strong><span style="font-family:Wingdings; font-size:12pt; ">
												<?php
															if($evaluation['maintien']){
																?>
																x
													<?php
															}
													?>

												</span></strong>
											</p>
										</td>
										<td style="width:432.65pt; border-top-style:solid; border-top-width:0.75pt; border-left-style:solid; border-left-width:0.75pt; border-bottom-style:solid; border-bottom-width:0.75pt; padding-right:5.03pt; padding-left:5.03pt; vertical-align:middle">
											<p style="margin-top:3pt; margin-bottom:3pt; line-height:16pt">
												<span style="font-family:Calibri; font-size:12pt">Maintien de l’agrément d’un organisme de formation déjà agréé</span>
											</p>
										</td>
									</tr>
									<tr>
										<td style="width:17.55pt; border-top-style:solid; border-top-width:0.75pt; border-right-style:solid; border-right-width:0.75pt; border-bottom-style:solid; border-bottom-width:0.75pt; padding-right:5.03pt; padding-left:5.03pt; vertical-align:middle">
											<p style="margin-top:0pt; margin-bottom:0pt; text-align:center; line-height:16pt">
												<strong><span style="font-family:Wingdings; font-size:12pt; ">
												<?php
															if($evaluation['refus_2']){
																?>
														x
													<?php
															}
													?>

												</span></strong>
											</p>
										</td>
										<td style="width:432.65pt; border-top-style:solid; border-top-width:0.75pt; border-left-style:solid; border-left-width:0.75pt; border-bottom-style:solid; border-bottom-width:0.75pt; padding-right:5.03pt; padding-left:5.03pt; vertical-align:middle">
											<p style="margin-top:3pt; margin-bottom:3pt; line-height:16pt">
												<span style="font-family:Calibri; font-size:12pt">Refus de l’agrément d’un organisme de formation déjà agréé</span>
											</p>
										</td>
									</tr>
									<tr>
										<td style="width:17.55pt; border-top-style:solid; border-top-width:0.75pt; border-right-style:solid; border-right-width:0.75pt; padding-right:5.03pt; padding-left:5.03pt; vertical-align:middle">
											<p style="margin-top:0pt; margin-bottom:0pt; text-align:center; line-height:16pt">
												<strong><span style="font-family:Wingdings; font-size:12pt; "></span></strong>
											</p>
										</td>
										<td style="width:432.65pt; border-top-style:solid; border-top-width:0.75pt; border-left-style:solid; border-left-width:0.75pt; padding-right:5.03pt; padding-left:5.03pt; vertical-align:middle">
											<p style="margin-top:3pt; margin-bottom:3pt; line-height:16pt">
												<span style="font-family:Calibri; font-size:12pt">Suggestions d’amélioration</span><span style="font-family:Calibri; font-size:12pt">&#xa0;</span><span style="font-family:Calibri; font-size:12pt">: </span><span style="font-family:Calibri; font-size:9pt">…………………………………………………………………………………………………………………….……</span>
											</p>
											<p style="margin-top:3pt; margin-bottom:3pt; font-size:9pt">
												<span style="font-family:Calibri">
													....
															<?=$evaluation['suggestion']?>
													..</span>
											</p>
										</td>
									</tr>
								</table>
							</div>
							<p style="margin-top:6pt; margin-bottom:6pt; text-align:right; font-size:11pt">
								<span style="font-family:Calibri">Responsable de l’évaluation :</span><span style="font-family:Calibri; font-size:9pt">Responsable.</span><span style="font-family:Calibri">&#xa0;&#xa0;&#xa0;&#xa0; </span><span style="font-family:Calibri">Date</span><span style="font-family:Calibri">&#xa0;</span><span style="font-family:Calibri">:</span><span style="font-family:Calibri; font-size:9pt">
															<?php
																if($evaluation['date_evaluation']){
																	echo $evaluation['date_evaluation'];
																}
																else{
																	echo date('Y-m-d');
																}
															?>
								</span><span style="font-family:Calibri; font-size:9pt">&#xa0; </span><span style="font-family:Calibri">&#xa0; </span><span style="font-family:Calibri">Signature</span><span style="font-family:Calibri">&#xa0;</span><span style="font-family:Calibri">: </span><span style="font-family:Calibri; font-size:9pt">
																<img style="height: 50px;" src="<?=$evaluation['signature']?>" alt="">
																
								</span>
							</p>
						</td>
					</tr>
					<tr style="height:0pt">
						<td style="width:32.5pt">
						</td>
						<td style="width:65.45pt">
						</td>
						<td style="width:272.25pt">
						</td>
						<td style="width:77.7pt">
						</td>
						<td style="width:63.2pt">
						</td>
						<td style="width:8.2pt">
						</td>
						<td style="width:50.9pt">
						</td>
					</tr>
				</table>
			</div>
			<p style="margin-top:3pt; margin-bottom:0pt; text-align:justify; font-size:10pt">
				<strong><span style="font-family:Calibri; ">*</span></strong><strong><span style="font-family:Calibri; ">&#xa0;</span></strong><strong><span style="font-family:Calibri; ">: Règles de notation</span></strong><strong><span style="font-family:Calibri; ">&#xa0;</span></strong><strong><span style="font-family:Calibri; ">:</span></strong><span style="font-family:Calibri"> Note de 1 à 5 comme suit</span><span style="font-family:Calibri">&#xa0;</span><span style="font-family:Calibri">:</span><span style="font-family:Calibri">&#xa0;&#xa0;&#xa0;&#xa0;&#xa0;&#xa0; </span><span style="font-family:Calibri">1 : Mauvais ; 2 : Moyen ; 3 : Assez bien ; 4 : Bien ; 5 : Excellent</span>
			</p>
			<p style="margin-top:3pt; margin-bottom:0pt; text-align:justify; font-size:10pt">
				<strong><span style="font-family:Calibri; ">**</span></strong><strong><span style="font-family:Calibri; ">&#xa0;</span></strong><strong><span style="font-family:Calibri; ">: Notation des critères</span></strong><strong><span style="font-family:Calibri; ">&#xa0;</span></strong><strong><span style="font-family:Calibri; ">: </span></strong><span style="font-family:Calibri">La notation de ces critères est effectuée en calculant la moyenne des notes attribuées par les participants à toutes les actions de formation réalisées.</span>
			</p>
			<p style="margin-top:3pt; margin-bottom:0pt; text-align:justify; font-size:11pt">
				<span style="font-family:Calibri">&#xa0;</span>
			</p>
		</div>
	<p style="bottom: 10px; right: 10px; position: absolute;"><a href="https://wordtohtml.net" target="_blank" style="font-size:11px; color: #d0d0d0">Converti en HTML avec WordToHTML.net</a></p>