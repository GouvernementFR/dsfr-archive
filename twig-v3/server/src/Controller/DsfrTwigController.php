<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\ComponentQuerySanitizer;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class DsfrTwigController extends AbstractController
{
    public function __construct(
        #[Autowire('%cors.allow_origin%')] private readonly string $corsOrigin,
        private readonly ComponentQuerySanitizer $componentQuerySanitizer,
    ) {}

    #[Route(path: '/dsfr-twig/{version}/component/{path}', name: 'component_version_show', requirements: ['path' => '.+'], priority: 20)]
    #[Route(path: '/dsfr-twig/{path}', name: 'component_show', requirements: ['path' => '.+'])]
    public function __invoke(Request $request, string $path): Response
    {
        // Découpe le chemin pour extraire le nom du composant
        $pathParts = explode('/', trim($path, '/'));
        $componentName = end($pathParts); // Dernier élément = nom du composant

        // Conversion kebab-case vers PascalCase
        $name = implode(
            array_map(
                array: explode(separator: '-', string: $componentName),
                callback: fn ($word) => ucfirst($word),
            )
        );

        $sanitizedArgs = $this->componentQuerySanitizer->sanitize($request->query->all());

        $response = $this->render(
            view: 'component.html.twig',
            parameters: [
                'name' => $name,
                'args' => $sanitizedArgs,
                'fullPath' => $path,
                'pathParts' => $pathParts,
            ],
        );

        $response->headers->set('Access-Control-Allow-Origin', $this->corsOrigin);
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type');

        return $response;
    }
}
