<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Pokemon;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use PokePHP\PokeApi;
use Symfony\Contracts\HttpClient\HttpClientInterface;




final class PokemonController extends AbstractController
{
#[Route('/pokemon/search', name: 'app_pokemon', methods: ['GET'])]
public function index(Request $request, EntityManagerInterface $em, HttpClientInterface $http): JsonResponse
{
    $name = $request->query->get('name');
    if (!$name) {
        return new JsonResponse(['erreur' => 'Le paramètre "name" est requis'], 400);
    }

    try {
        // 🔍 On va chercher les infos du Pokémon par son nom
        $apiUrl = "https://pokeapi.co/api/v2/pokemon/" . strtolower($name);
        $response = $http->request('GET', $apiUrl);
        $data = $response->toArray(); // Convertit en tableau PHP

    } catch (\Exception $e) {
        return new JsonResponse(['erreur' => 'Pokémon non trouvé'], 404);
    }

    // Vérifie si ce Pokémon existe déjà dans la BDD
    $repo = $em->getRepository(Pokemon::class);
    $existing = $repo->findOneBy(['name' => $data['name']]);
    if ($existing) {
        return new JsonResponse([
            'message' => 'Pokemon déjà existant dans la base de données',
            'pokemon' => [
                'id' => $existing->getId(),
                'name' => $existing->getName(),
                'type' => $existing->getType(),
                'imageUrl' => $existing->getImageUrl(),
            ]
        ], 200);
    }

    // sinon Création d’un nouveau Pokémon
    $types = array_map(fn($t) => $t['type']['name'], $data['types']);
    $typeString = implode(' · ', $types);

    $newPokemon = new Pokemon();
    $newPokemon->setName($data['name']);
    $newPokemon->setType($typeString);
    $newPokemon->setImageUrl($data['sprites']['front_default']);

    $em->persist($newPokemon);
    $em->flush();

    return $this->json([
        'message' => 'Pokemon ajouté avec succès',
        'pokemon' => [
            'id' => $newPokemon->getId(),
            'name' => $newPokemon->getName(),
            'type' => $newPokemon->getType(),
            'imageUrl' => $newPokemon->getImageUrl(),
        ]
    ]);
}
 // route pour charger les Pokémon depuis l'API PokeAPI et les enregistrer en base de données  
#[Route('/pokemons', name: 'pokemon_list_initial', methods: ['GET'])]
public function listInitial(Request $request, EntityManagerInterface $em, HttpClientInterface $http): JsonResponse
{
    try {
        $response = $http->request('GET', 'https://pokeapi.co/api/v2/pokemon?limit=150');
        $data = $response->toArray();

        if (!isset($data['results'])) {
            return new JsonResponse(['erreur' => 'Aucun Pokémon trouvé'], 404);
        }

        $repo = $em->getRepository(Pokemon::class);

        foreach ($data['results'] as $entry) {
            if (!isset($entry['name'])) continue;

            $detailResponse = $http->request('GET', $entry['url']);
            $pokemonData = $detailResponse->toArray();

            if (
                !isset($pokemonData['id'], $pokemonData['name'], $pokemonData['sprites']['front_default'], $pokemonData['types'])
            ) continue;

            // Si déjà en DB → on saute
            if ($repo->find($pokemonData['id'])) continue;

            $types = array_map(fn($t) => $t['type']['name'], $pokemonData['types']);
            $typeString = implode(' · ', $types);

            $newPokemon = new Pokemon();
            $newPokemon->setName($pokemonData['name']);
            $newPokemon->setType($typeString);
            $newPokemon->setImageUrl($pokemonData['sprites']['front_default']);

            $em->persist($newPokemon);
        }

        $em->flush();

        //On retourne maintenant tous les Pokémon présents en base pour confirmation
        $pokemons = $repo->findAll();
        $result = array_map(function (Pokemon $p) {
            return [
                'id' => $p->getId(),
                'name' => $p->getName(),
                'type' => $p->getType(),
                'imageUrl' => $p->getImageUrl(),
            ];
        }, $pokemons);

        return $this->json([
            'message' => 'Import terminé. Voici tous les Pokémon en base.',
            'pokemons' => $result,
        ]);

    } catch (\Exception $e) {
        return new JsonResponse(['error' => 'Erreur : ' . $e->getMessage()], 500);
    }
}
// route pour charger les Pokémon par pagination pour éviter de charger tous les Pokémon en une seule fois
    #[Route('/pokemons/load-more', name: 'pokemon_list_paginated', methods: ['GET'])]
    public function loadMore(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $offset = (int) $request->query->get('offset', 0);
        $limit = (int) $request->query->get('limit', 20);

        $pokemons = $em->getRepository(Pokemon::class)->findBy([], ['id' => 'ASC'], $limit, $offset);

        $data = array_map(function (Pokemon $pokemon) {
            return [
                'id' => $pokemon->getId(),
                'name' => ucfirst($pokemon->getName()),
                'type' => $pokemon->getType(),
                'image' => $pokemon->getImageUrl(),
            ];
        }, $pokemons);

        return $this->json([
            'count' => count($data),
            'results' => $data
        ]);
    }

}


