<?php

namespace App\Controller;

use App\Repository\TaskRepository;
use App\Form\TaskType;
use App\Entity\Task;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TaskController extends AbstractController
{
    #[Route('/', name: 'task_index')]
    public function index(
        Request $request,
        TaskRepository $repo,
        EntityManagerInterface $em
    ): Response //em envoie vers bdd
    {


        $task = new Task;
        $form = $this->createForm(TaskType::class, $task);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            $task->setIsDone(false);
            $task->setCreatedAt(new \DateTimeImmutable());
            $em->persist($task);
            $em->flush();

            return $this->redirectToRoute('task_index'); //quand on insère des données on redirige pour éviter le renvoi de form plusieurs fois
        }


        // $tasks = $repo->findAll(); // recup la liste des tâches
        // dd($tasks);
        // d = dump and die : c'est le var dump 
        return $this->render('task/index.html.twig', [

            'tasks' => $repo->findBy([], ['createdAt' => 'DESC']), //recup la liste des tâches triées par date de création 
            'form' => $form,



        ]);
    }


    #[Route('/task/complete', name: 'task_complete')]
    public function complete(Request $request, TaskRepository $repo, EntityManagerInterface $em): Response
    {

        $id = $request->getPayload()->get('Id');

        $task = $repo->find($id);

        if ($task == null) {
            throw $this->createNotFoundException("tâche non trouvée");
        }


        $task->setIsDone(!$task->isDone());
        $em->flush();
        $this->addFlash('success', 'tâche complétée');

        return $this->redirectToRoute('task_index');
    }

    #[Route('/task/delete', name: 'task_delete')]
    public function delete(Request $request, TaskRepository $repo, EntityManagerInterface $em): Response
    {
        $id = $request->getPayload()->get('Id');
        $task = $repo->find($id);

        if ($task == null) {
            throw $this->createNotFoundException("tâche non trouvée");
        }

        $em->remove($task);
        $em->flush();
        $this->addFlash('success', 'tâche supprimée');
        return $this->redirectToRoute('task_index');
    }
}
