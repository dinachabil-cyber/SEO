<?php

namespace App\Controller;

use App\Entity\Page;
use App\Entity\Site;
use App\Form\PageType;
use App\Repository\PageRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/site/{site}/page', requirements: ['site' => '\d+'])]
class PageController extends AbstractController
{
    #[Route('/new', name: 'app_page_new', methods: ['GET', 'POST'])]
    public function new(Request $request, Site $site, EntityManagerInterface $entityManager): Response
    {
        $page = new Page();
        $page->setSite($site);

        $form = $this->createForm(PageType::class, $page);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            if (!$form->isValid()) {
                $this->addFlash('error', 'Please correct the errors below and try again.');

                return $this->render('admin/page/new.html.twig', [
                    'page' => $page,
                    'site' => $site,
                    'form' => $form,
                ]);
            }

            $entityManager->persist($page);
            $entityManager->flush();

            $this->addFlash('success', 'Page créée avec succès');

            return $this->redirect($request->headers->get('referer') ?? $this->generateUrl('app_page_builder', ['siteId' => $site->getId(), 'pageId' => $page->getId()]));
        }

        return $this->render('admin/page/new.html.twig', [
            'page' => $page,
            'site' => $site,
            'form' => $form,
        ]);
    }

    #[Route('/{pageId}/edit', name: 'app_page_edit', methods: ['GET', 'POST'], requirements: ['pageId' => '\d+'])]
    public function edit(Request $request, Site $site, int $pageId, PageRepository $pageRepository, EntityManagerInterface $entityManager): Response
    {
        $page = $pageRepository->find($pageId);
        
        if (!$page || $page->getSite()->getId() !== $site->getId()) {
            $this->addFlash('error', 'Page non trouvée');
            return $this->redirectToRoute('app_site_show', ['id' => $site->getId()], Response::HTTP_SEE_OTHER);
        }

        $form = $this->createForm(PageType::class, $page);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            if (!$form->isValid()) {
                $this->addFlash('error', 'Please correct the errors below and try again.');

                return $this->render('admin/page/edit.html.twig', [
                    'page' => $page,
                    'site' => $site,
                    'form' => $form,
                ]);
            }

            $entityManager->flush();

            $this->addFlash('success', 'Page mise à jour avec succès');

            return $this->redirect($request->headers->get('referer') ?? $this->generateUrl('app_site_show', ['id' => $site->getId()]));
        }

        return $this->render('admin/page/edit.html.twig', [
            'page' => $page,
            'site' => $site,
            'form' => $form,
        ]);
    }

    #[Route('/{pageId}/delete', name: 'app_page_delete', methods: ['POST'], requirements: ['pageId' => '\d+'])]
    public function delete(Request $request, Site $site, int $pageId, PageRepository $pageRepository, EntityManagerInterface $entityManager): Response
    {
        $page = $pageRepository->find($pageId);
        
        if (!$page || $page->getSite()->getId() !== $site->getId()) {
            $this->addFlash('error', 'Page non trouvée');
            return $this->redirectToRoute('app_site_show', ['id' => $site->getId()], Response::HTTP_SEE_OTHER);
        }

        if ($this->isCsrfTokenValid('delete' . $page->getId(), $request->request->get('_token'))) {
            $entityManager->remove($page);
            $entityManager->flush();

            $this->addFlash('success', 'Page supprimée avec succès');
        } else {
            $this->addFlash('error', 'Jeton CSRF invalide');
        }

        return $this->redirect($request->headers->get('referer') ?? $this->generateUrl('app_site_show', ['id' => $site->getId()]));
    }
}
