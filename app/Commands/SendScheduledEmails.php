<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\EmailModel;
use App\Models\DestinataireModel;
use App\Models\EmailLogModel;

class SendScheduledEmails extends BaseCommand
{
    protected $group = 'App';
    protected $name = 'send:scheduled';
    protected $description = 'Envoie automatiquement les emails programmés';

    public function run(array $params)
    {
        CLI::write('Recherche des emails à envoyer...', 'yellow');

        $emailModel = new EmailModel();
        $destModel  = new DestinataireModel();
        $logModel   = new EmailLogModel();

        //  Chercher emails en attente dont la date est passée
        $emails = $emailModel
            ->where('statut', 'en_attente')
            ->where('scheduled_at <=', date('Y-m-d H:i:s'))
            ->findAll();

        if (empty($emails)) {
            CLI::write('Aucun email à envoyer.', 'red');
            return;
        }
        CLI::write(count($emails) . ' email(s) trouvé(s).', 'green');

        $totalSent = 0;
        $totalFailed = 0;


         //  Parcours des emails
        foreach ($emails as $email) {

            //  Récupérer les destinataires liés à cet email
            $destinataires = $destModel
                ->where('email_id', $email['id'])
                ->findAll();


                if (empty($destinataires)) {
                    CLI::write('Aucun destinataire trouvé.', 'red');
                    continue;
                }

            foreach ($destinataires as $dest) {

                try {

                    //  Simulation d’envoi
                    CLI::write("Envoi à : " . $dest['email'], 'green');

              

                    //  Enregistrer log succès
                    $logModel->insert([
                        'email_id' => $email['id'],
                        'destinataire_id' => $dest['id'],
                        'statut' => 'envoye',
                        'message' => 'Email envoyé avec succès'
                    ]);

                    $totalSent++;
                } catch (\Exception $e) {
 
                    CLI::erreur("Erreur en envoyant à : " . $dest['email'] . " - " . $e->getMessage());

                    //  Log erreur
                    $logModel->insert([
                        'email_id' => $email['id'],
                        'destinataire_id' => $dest['id'],
                        'statut' => 'echec',
                        'message' => $e->getMessage()
                    ]);
                    $totalFailed++;
                }
            }

            //  Mettre à jour statut email
            $emailModel->update($email['id'], [
                'statut' => 'envoye'
            ]);
        }

          //  Résumé final
          CLI::newLine();
          CLI::write('===== RESUME =====', 'cyan');
          CLI::write('Emails envoyés avec succès : ' . $totalSent, 'green');
          CLI::write('Emails en échec : ' . $totalFailed, 'red');
          CLI::newLine();

        CLI::write('Traitement terminé.', 'blue');
    }
}