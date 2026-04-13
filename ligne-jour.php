

    <tr>
        <td><?=$Id_lieu;?></td>
        <td><?=$monTab["nom"];?></td>
        <td><?= ($lundi) ? 'Travaillé' : 'Repos'; ?></td> <!--opérateur ternaire (condition) ? valeur_si_vrai : valeur_si_faux;-->
        <td><?= ($mardi) ? 'Travaillé' : 'Repos'; ?></td>
        <td><?= ($mercredi) ? 'Travaillé' : 'Repos'; ?></td>
        <td><?= ($jeudi) ? 'Travaillé' : 'Repos'; ?></td>
       <td><?= ($vendredi) ? 'Travaillé' : 'Repos'; ?></td>
    </tr>
