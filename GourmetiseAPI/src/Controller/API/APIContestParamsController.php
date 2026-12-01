<?php
namespace App\Controller\API;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Entity\ContestParams;
use App\Enum\Status;
use App\Repository\ContestParamsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Serializer\SerializerInterface;


/**
 * Contrôleur de gestion des paramètres du concours
 *
 * Définit les routes de l'API REST permettant de consulter,
 * créer, modifier et supprimer les paramètres du concours
 */
class APIContestParamsController extends AbstractController{
    #[Route('/api/contestParams', methods :["GET"])]
    public function getContestParams(ContestParamsRepository $repository) : JsonResponse
    {
        $contestParams = $repository->find(1);
        if (!$contestParams)
            return new JsonResponse(
                ['message'=>'Aucun concours n\'existe'],
                Response::HTTP_NOT_FOUND);
        return $this->json($contestParams, Response::HTTP_OK, [], ['groups' => ['ContestParams:Read']]);
    }

    #[Route('/api/contestParams', methods :["POST"])]
    public function createContestParams(
        Request $request, 
        EntityManagerInterface $entityManager,
        SerializerInterface $serializer
    ) : JsonResponse
    {
        // vérifier si les paramètres du concours existent déjà
        $contestParams = $entityManager->getRepository(ContestParams::class)->find(1);
        if ($contestParams) {
            return new JsonResponse(
                ['message'=>'Concours déjà existant'],
                Response::HTTP_CONFLICT);
        }
    
        // récupérer le contenu JSON de la requête
        $data = $request->getContent();
        try {
            // désérialiser le JSON en une instance de l'entité ContestParams
            $contestParams = $serializer->deserialize($data, ContestParams::class, 'json', ['groups' => 'ContestParams:Write']);
            // enregistrer le ContestParams dans la base de données
            $entityManager->persist($contestParams);
            $entityManager->flush();

            // envoyer réponse de succès de la création
            return new JsonResponse(
                ['message'=>'Concours créé avec succès'],
                Response::HTTP_CREATED);
        } 
        catch (\Exception $e) {
            return new JsonResponse(
                ['message'=>'Concours déjà existant'],
                Response::HTTP_BAD_REQUEST);
        }
    }

    #[Route('/api/contestParams', methods :["PATCH"])]
    public function updateContestParams(
        Request $request, 
        EntityManagerInterface $entityManager
    ) : JsonResponse
    {
        // trouver le contestParams dans la base de données
        $contestParams = $entityManager->getRepository(ContestParams::class)->find(1);
        if (!$contestParams) {
            return new JsonResponse(
                ['message'=>'Aucun concours n\'existe'],
                Response::HTTP_NOT_FOUND);
        }
        // récupérer le contenu JSON de la requête
        $data = $request->getContent();
        try {
            // désérialiser le JSON et mise à jour de l'entité ContestParams
            $data = json_decode($request->getContent(),true);
            $contestParams->setTitle($data['title'] ?? $contestParams->getTitle());
            $contestParams->setDescription($data['description'] ?? $contestParams->getDescription());
            // status : convertir la chaîne en enum
            if (isset($data['status'])) {
                $status = Status::tryFrom($data['status']);
                if ($status === null) {
                    return new JsonResponse(
                        ['message' => 'Le statut fourni est invalide'],
                        Response::HTTP_BAD_REQUEST
                    );
                }
                $contestParams->setStatus($status);
            }
            // enregistrer le concurrent modifié dans la base de données
            $entityManager->flush();
            // envoyer réponse de succès de la mise à jour
            return new JsonResponse(
                ['message'=>'Concours mis à jour'],
                Response::HTTP_OK);
        }
        catch (\Exception $e) {
            return new JsonResponse(
                ['error' => $e->getMessage()],
                Response::HTTP_BAD_REQUEST);
        }
    }

    #[Route('/api/contestParams', methods :["DELETE"])]
    public function deleteContestParams(EntityManagerInterface $entityManager) : JsonResponse
    {
        // récupère l'entité à supprimer
        $contestParams = $entityManager->getRepository(ContestParams::class)->find(1);
        // vérifie si l'entité existe
        if (!$contestParams) {
            return new JsonResponse(
                ['message'=>'Aucun concours à supprimer'],
                Response::HTTP_NOT_FOUND);
        }
        // supprime l'entité de la base de données
        $entityManager->remove($contestParams);
        $entityManager->flush();
        // retourne une réponse HTTP 204 No Content
        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }


}