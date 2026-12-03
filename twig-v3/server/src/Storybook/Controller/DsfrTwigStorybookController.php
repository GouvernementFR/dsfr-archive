<?php

declare(strict_types=1);

namespace Storybook\Controller;

use App\Service\ComponentQuerySanitizer;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\UX\TwigComponent\ComponentFactory;
use Twig\Environment;

final class DsfrTwigStorybookController extends AbstractController
{
    public function __construct(
        #[Autowire('%cors.allow_origin%')] private readonly string $corsOrigin,
        private readonly ComponentQuerySanitizer $componentQuerySanitizer,
        #[Autowire(service: 'ux.twig_component.component_factory')]
        private readonly ComponentFactory $componentFactory,
        private readonly Environment $twig,
    ) {}

    #[Route(path: '/dsfr-twig/{version}/story/{path}', name: 'storybook_component_version_show', requirements: ['path' => '.+'], priority: 20)]
    #[Route(path: '/dsfr-twig/story/{path}', name: 'storybook_component_show', requirements: ['path' => '.+'], priority: 10)]
    public function __invoke(Request $request, string $path): Response
    {
        $pathParts = explode('/', trim($path, '/'));
        $componentName = end($pathParts);

        $name = implode(
            array_map(
                array: explode(separator: '-', string: $componentName),
                callback: fn ($word) => ucfirst($word),
            )
        );

        if ($request->query->get('source') === 'twig') {
            $template = $this->componentFactory->metadataFor($name)->getTemplate();
            $code = $this->twig->getLoader()->getSourceContext($template)->getCode();

            return $this->withCors(new Response($code, Response::HTTP_OK, [
                'Content-Type' => 'text/plain; charset=UTF-8',
            ]));
        }

        $sanitizedArgs = $this->componentQuerySanitizer->sanitize($request->query->all());

        $theme = $sanitizedArgs['theme'] ?? 'light';
        if (!is_string($theme) || !in_array($theme, ['light', 'dark'], true)) {
            $theme = 'light';
        }
        unset($sanitizedArgs['theme']);

        $response = $this->render(
            view: '@storybook/component.html.twig',
            parameters: [
                'name' => $name,
                'args' => $sanitizedArgs,
                'theme' => $theme,
                'fullPath' => $path,
                'pathParts' => $pathParts,
            ],
        );

        return $this->withCors($response);
    }

    private function withCors(Response $response): Response
    {
        $response->headers->set('Access-Control-Allow-Origin', $this->corsOrigin);
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type');

        return $response;
    }
}
