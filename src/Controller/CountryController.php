<?php

namespace App\Controller;

use App\Entity\Pays;
use App\Repository\InternationalRepository;
use App\Repository\PaysRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('IS_AUTHENTICATED_REMEMBERED')]
final class CountryController extends AbstractController
{
    #[Route('/country', name: 'app_country')]
    public function index(Request $request, PaysRepository $paysRepo): Response
    {
        $searchText = $request->query->get('search', '');
        $countries = $paysRepo->findAllOrderedByNameWithCountryCount();

        if ('' !== $searchText) {
            $countries = array_filter($countries, fn ($row) => str_contains(
                mb_strtolower($row['country']->getNomPays()),
                mb_strtolower($searchText)
            ));
        }

        return $this->render('country/index.html.twig', [
            'countries' => $countries,
            'searchText' => $searchText,
        ]);
    }

    #[Route('/country/{id}', name: 'app_country_id', requirements: ['id' => '\d+'])]
    public function show(Pays $country, InternationalRepository $internationalRepo, Request $request): Response
    {
        $searchText = $request->query->get('search', '');
        $students = $internationalRepo->findByCountryOrdered($country);

        if ('' !== $searchText) {
            $students = array_filter($students, fn ($student) => str_contains(
                mb_strtolower($student->getNomEtud().' '.$student->getPnomEtud()),
                mb_strtolower($searchText)
            ));
        }

        return $this->render('country/show.html.twig', [
            'country' => $country,
            'students' => $students,
            'searchText' => $searchText,
        ]);
    }
}
