<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    private function getArticles()
    {
        return [
            [
                'slug' => 'the-perfect-pour-mastering-v60',
                'title' => 'The Perfect Pour: Mastering the Art of V60',
                'excerpt' => 'Discover the secrets to brewing the perfect cup of coffee using the V60 method. From water temperature to the perfect grind size.',
                'image' => 'images/article/choi-sungwoo-XiyR0BXRIsI-unsplash.jpg',
                'date' => 'May 12, 2026',
                'author' => 'Alexander Pierce',
                'content' => '<p class="mb-4">Brewing coffee with a V60 is often considered both a science and an art. The conical shape and large single hole at the bottom allow for an incredibly clean and vibrant cup, provided you control all the variables correctly.</p><p class="mb-4">First, consider your grind size. For a V60, you typically want a medium-fine grind, resembling sea salt. If your coffee tastes too bitter, coarsen the grind. If it’s sour or weak, make it finer.</p><h3 class="text-2xl font-bold mt-8 mb-4">The Bloom</h3><p class="mb-4">The bloom is a crucial step. Pour just enough water to wet all the grounds and let it sit for 30-45 seconds. This allows trapped carbon dioxide to escape, preventing it from souring your extraction.</p><p>Ultimately, mastering the V60 takes practice, patience, and a willingness to experiment. Happy brewing!</p>'
            ],
            [
                'slug' => 'understanding-coffee-roasts',
                'title' => 'Understanding Coffee Roasts: Light, Medium, and Dark',
                'excerpt' => 'Ever wondered what the difference is between a light roast and a dark roast? We break down the flavor profiles and characteristics.',
                'image' => 'images/article/enis-yavuz-sBS-Ufi0f1g-unsplash.jpg',
                'date' => 'May 20, 2026',
                'author' => 'Sarah Jenkins',
                'content' => '<p class="mb-4">When you step into a specialty coffee shop, you are often greeted by terms like "Light Roast" or "French Roast". But what do these terms actually mean for your cup?</p><h3 class="text-2xl font-bold mt-8 mb-4">Light Roast</h3><p class="mb-4">Light roasts are roasted for the shortest amount of time. They typically have no oil on the surface of the beans and boast a bright, acidic flavor profile. This roast level preserves the unique characteristics of the bean\'s origin.</p><h3 class="text-2xl font-bold mt-8 mb-4">Medium & Dark Roasts</h3><p>As the beans roast longer, they develop deeper, more caramelised sugars. Medium roasts strike a balance between acidity and body, while dark roasts (like Espresso or French roast) are characterized by their bold, chocolatey, and sometimes smoky notes.</p>'
            ],
            [
                'slug' => 'origins-of-arabica',
                'title' => 'The Origins of Arabica: A Journey to Ethiopia',
                'excerpt' => 'Take a deep dive into the birthplace of coffee and explore why Ethiopian Arabica remains the gold standard in the specialty coffee world.',
                'image' => 'images/article/ivan-torres-VQNuIzV8MBA-unsplash.jpg',
                'date' => 'June 02, 2026',
                'author' => 'David O\'Connor',
                'content' => '<p class="mb-4">Legend has it that coffee was discovered in the lush forests of Ethiopia by a goat herder named Kaldi. Whether true or not, there is no denying that Ethiopia is the spiritual homeland of Coffea Arabica.</p><p class="mb-4">Ethiopian coffees are celebrated for their incredible diversity of flavor. Depending on the region and processing method, they can taste like anything from jasmine and Earl Grey tea to ripe blueberries and strawberries.</p><p>In regions like Yirgacheffe and Sidamo, coffee is grown at high altitudes under the shade of native trees, allowing the cherries to mature slowly and develop complex sugars. This is why Ethiopian Arabica remains a favorite among coffee connoisseurs worldwide.</p>'
            ],
            [
                'slug' => 'cafe-quality-espresso-at-home',
                'title' => 'How to Build a Cafe-Quality Espresso Setup at Home',
                'excerpt' => 'Want to pull the perfect espresso shot in your own kitchen? Here is a guide to the essential gear you need to get started.',
                'image' => 'images/article/tabitha-turner-KWZ-rg9o76A-unsplash.jpg',
                'date' => 'June 08, 2026',
                'author' => 'Michael Chen',
                'content' => '<p class="mb-4">Building a home espresso setup can be intimidating, but it doesn\'t have to be. While you can spend thousands of dollars on equipment, all you really need are a few quality essentials.</p><h3 class="text-2xl font-bold mt-8 mb-4">The Grinder is King</h3><p class="mb-4">If there is one rule in home espresso, it is this: invest in a good grinder. A cheap espresso machine with a high-end grinder will produce significantly better coffee than a $3,000 machine paired with a poor grinder. Look for flat burr or high-quality conical burr grinders designed specifically for espresso.</p><p>Next, focus on a machine with stable temperature control (PID) and a good steam wand if you enjoy milk drinks. Finally, don\'t forget a precision tamper and an accurate scale!</p>'
            ],
            [
                'slug' => 'sustainable-sourcing-fair-trade',
                'title' => 'Sustainable Sourcing: Why Fair Trade Coffee Matters',
                'excerpt' => 'Behind every cup of coffee is a farmer. Learn why supporting ethical and sustainable sourcing is crucial for the future of coffee.',
                'image' => 'images/article/zarak-khan-69ilqMz0p1s-unsplash.jpg',
                'date' => 'June 11, 2026',
                'author' => 'Elena Rodriguez',
                'content' => '<p class="mb-4">The global coffee industry is immense, but the farmers who cultivate the beans often see only a fraction of the profits. This is why sustainable sourcing and Fair Trade practices are so vital.</p><p class="mb-4">When you purchase ethically sourced coffee, you are ensuring that farmers are paid a living wage. This financial stability allows them to invest back into their farms, improving quality and implementing environmentally friendly practices.</p><p>Moreover, sustainable farming practices protect the delicate ecosystems where coffee grows. By choosing roasters who prioritize transparency and ethical sourcing, you are casting a vote for a better, more equitable future for the entire coffee supply chain.</p>'
            ],
        ];
    }

    public function index()
    {
        $articles = $this->getArticles();
        return view('articles.index', compact('articles'));
    }

    public function show($slug)
    {
        $articles = collect($this->getArticles());
        $article = $articles->firstWhere('slug', $slug);

        if (!$article) {
            abort(404);
        }

        return view('articles.show', compact('article', 'articles'));
    }
}
