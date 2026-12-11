<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /** Public pages listed in the sitemap, by route name. */
    private const PAGES = [
        '/', 'services.index', 'about', 'contacts', 'articles.index',
        'services.appalti', 'services.partenariato', 'services.difesa', 'services.controversie', 'services.altri',
        'services.detail.stazioni', 'services.detail.imprese', 'services.detail.professionisti', 'services.detail.esecuzione',
        'arbitrati', 'arbitrato-appalti', 'cct', 'contenziosi_civili', 'difesa_contenziosi_civili', 'difesa_tar',
        'contenziosi_tar', 'proc_anac', 'procedimenti_anac', 'stragiudiziali_appalti', 'altri',
        'contratti_obbligazioni', 'diritti_reali', 'privacy', 'cookies',
    ];

    public function __invoke(): Response
    {
        $urls = collect(self::PAGES)
            ->filter(fn ($name) => app('router')->has($name))
            ->map(fn ($name) => ['loc' => route($name), 'lastmod' => null]);

        $articles = Article::where('status', 'published')
            ->orderByDesc('updated_at')
            ->get(['id', 'updated_at'])
            ->map(fn ($a) => ['loc' => route('articles.show', $a->id), 'lastmod' => optional($a->updated_at)->toAtomString()]);

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls->concat($articles) as $u) {
            $xml .= '  <url><loc>'.e($u['loc']).'</loc>'
                .($u['lastmod'] ? '<lastmod>'.$u['lastmod'].'</lastmod>' : '')
                .'</url>'."\n";
        }
        $xml .= '</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
