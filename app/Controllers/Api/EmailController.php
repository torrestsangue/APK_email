<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\EmailModel;
use App\Models\DestinataireModel;
use App\Models\EmailLogModel;

class EmailController extends ResourceController
{
    protected $format = 'json'; // Réponse JSON automatique

    public function create()
    { 

        $emailModel = new EmailModel();
        $destModel  = new DestinataireModel();

        // Récupération JSON envoyé par Postman
        $data = $this->request->getJSON();

        // Insertion email principal
        $emailId = $emailModel->insert([
            'user_id'      => $data->user_id,
            'sujet'        => $data->sujet,
            'contenu'      => $data->contenu,
            'statut'       => 'en_attente',
            'scheduled_at' => $data->scheduled_at ?? null
        ]);

        // Insertion des destinataires
        foreach ($data->destinataires as $dest) {
            $destModel->insert([
                'email_id' => $emailId,
                'adresse'  => $dest->adresse,
                'type'     => $dest->type
            ]);
        }

        return $this->respondCreated([
            'message' => 'Email enregistré avec succès',
            'email_id'=> $emailId
        ]);
    }

    // Envoi immédiat
    public function send($id)
    {

        $emailModel = new EmailModel();
        $destModel  = new DestinataireModel();
        $logModel   = new EmailLogModel();

        // Récupérer email
        $email = $emailModel->find($id);

        // Récupérer destinataires
        $destinataires = $destModel->where('email_id',$id)->findAll();

        $emailService = \Config\Services::email();

        // Insertion destinataires

        foreach ($destinataires as $dest) {

            $emailService->setTo($dest['adresse']);
            $emailService->setSubject($email['sujet']);
            $emailService->setMessage($email['contenu']);

            if ($emailService->send()) {

                // Log succès
                $logModel->insert([
                    'email_id' => $id,
                    'adresse'  => $dest['adresse'],
                    'statut'   => 'envoye'
                ]);

            } else {

                // Log erreur
                $logModel->insert([
                    'email_id' => $id,
                    'adresse'  => $dest['adresse'],
                    'statut'   => 'echec',
                    'erreur'   => $emailService->printDebugger(['headers'])
                ]);
            }

            $emailService->clear();
        }

        $emailModel->update($id,['statut'=>'envoye']);

        return $this->respond(['message'=>'Email envoyé']);
    }
}