<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* catalog/view/template/common/header.twig */
class __TwigTemplate_7c8d39e7c1c0f33109d247a71b99b99a extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<!DOCTYPE html>
<html dir=\"";
        // line 2
        yield ($context["direction"] ?? null);
        yield "\" lang=\"";
        yield ($context["lang"] ?? null);
        yield "\">
<head>
  <meta charset=\"UTF-8\"/>
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
  <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\">
  <title>";
        // line 7
        yield ($context["title"] ?? null);
        yield "</title>
  <base href=\"";
        // line 8
        yield ($context["base"] ?? null);
        yield "\"/>
  ";
        // line 9
        if (($context["description"] ?? null)) {
            // line 10
            yield "    <meta name=\"description\" content=\"";
            yield ($context["description"] ?? null);
            yield "\"/>
  ";
        }
        // line 12
        yield "  ";
        if (($context["keywords"] ?? null)) {
            // line 13
            yield "    <meta name=\"keywords\" content=\"";
            yield ($context["keywords"] ?? null);
            yield "\"/>
  ";
        }
        // line 15
        yield "  <script src=\"";
        yield ($context["jquery"] ?? null);
        yield "\" type=\"text/javascript\"></script>
  <link href=\"";
        // line 16
        yield ($context["icons"] ?? null);
        yield "\" rel=\"stylesheet\" type=\"text/css\"/>
  <link href=\"catalog/view/stylesheet/tailwind.css\" type=\"text/css\" rel=\"stylesheet\"/>
  <link href=\"";
        // line 18
        yield ($context["bootstrap"] ?? null);
        yield "\" type=\"text/css\" rel=\"stylesheet\" media=\"screen\"/>
  <link href=\"";
        // line 19
        yield ($context["stylesheet"] ?? null);
        yield "\" type=\"text/css\" rel=\"stylesheet\"/>
  <script src=\"catalog/view/javascript/common.js\" type=\"text/javascript\"></script>
  ";
        // line 21
        if (($context["icon"] ?? null)) {
            // line 22
            yield "    <link rel=\"icon\" href=\"";
            yield ($context["icon"] ?? null);
            yield "\" type=\"image/png\">
  ";
        }
        // line 24
        yield "  ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["styles"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["style"]) {
            // line 25
            yield "    <link href=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["style"], "href", [], "any", false, false, false, 25);
            yield "\" type=\"text/css\" rel=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["style"], "rel", [], "any", false, false, false, 25);
            yield "\" media=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["style"], "media", [], "any", false, false, false, 25);
            yield "\"/>
  ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['style'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 27
        yield "  ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["scripts"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["script"]) {
            // line 28
            yield "    <script src=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["script"], "href", [], "any", false, false, false, 28);
            yield "\" type=\"text/javascript\"></script>
  ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['script'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 30
        yield "  ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["links"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["link"]) {
            // line 31
            yield "    <link href=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["link"], "href", [], "any", false, false, false, 31);
            yield "\" rel=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["link"], "rel", [], "any", false, false, false, 31);
            yield "\"/>
  ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['link'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 33
        yield "  ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["analytics"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["analytic"]) {
            // line 34
            yield "    ";
            yield $context["analytic"];
            yield "
  ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['analytic'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 36
        yield "</head>
<body class=\"bg-gray-50 font-sans text-gray-900 min-h-screen flex flex-col\">

<!-- Alerts Container -->
<div id=\"alert\" class=\"fixed top-4 right-4 z-[100] space-y-2 max-w-sm w-full pointer-events-none\">
</div>

<!-- Top Bar -->
<div class=\"bg-gray-900 text-gray-300 text-sm\">
  <div class=\"container-shop\">
    <div class=\"flex items-center justify-between py-2\">
      <div class=\"flex items-center gap-6\">
        ";
        // line 48
        yield ($context["currency"] ?? null);
        yield "
        ";
        // line 49
        yield ($context["language"] ?? null);
        yield "
      </div>
      <div class=\"flex items-center gap-6\">
        <a href=\"";
        // line 52
        yield ($context["contact"] ?? null);
        yield "\" class=\"hover:text-white transition-colors flex items-center gap-1.5\">
          <i class=\"fa-solid fa-phone text-xs\"></i>
          <span class=\"hidden sm:inline\">";
        // line 54
        yield ($context["telephone"] ?? null);
        yield "</span>
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Main Header -->
<header class=\"bg-white sticky top-0 z-50 border-b border-gray-100\">
  <div class=\"container-shop\">
    <div class=\"flex items-center gap-6 py-4\">
      
      <!-- Logo -->
      <div id=\"logo\" class=\"flex-shrink-0\">
        ";
        // line 68
        if (($context["logo"] ?? null)) {
            // line 69
            yield "          <a href=\"";
            yield ($context["home"] ?? null);
            yield "\" class=\"block\">
            <img src=\"";
            // line 70
            yield ($context["logo"] ?? null);
            yield "\" alt=\"";
            yield ($context["name"] ?? null);
            yield "\" class=\"h-10 w-auto\"/>
          </a>
        ";
        } else {
            // line 73
            yield "          <a href=\"";
            yield ($context["home"] ?? null);
            yield "\" class=\"text-xl font-bold text-gray-900 hover:text-primary-600 transition-colors\">
            ";
            // line 74
            yield ($context["name"] ?? null);
            yield "
          </a>
        ";
        }
        // line 77
        yield "      </div>

      <!-- Search -->
      <div class=\"flex-1 max-w-xl hidden md:block\">
        ";
        // line 81
        yield ($context["search"] ?? null);
        yield "
      </div>

      <!-- Actions -->
      <div class=\"flex items-center gap-2 ml-auto\">
        
        <!-- Mobile Search Toggle -->
        <button type=\"button\" id=\"mobile-search-toggle\" class=\"btn-icon md:hidden\">
          <i class=\"fa-solid fa-magnifying-glass\"></i>
        </button>

        <!-- Account Dropdown -->
        <div class=\"dropdown\">
          <button type=\"button\" class=\"btn-icon relative\" data-bs-toggle=\"dropdown\" aria-expanded=\"false\">
            <i class=\"fa-solid fa-user\"></i>
          </button>
          <ul class=\"dropdown-menu dropdown-menu-end bg-white rounded-xl shadow-lg border border-gray-100 py-2 min-w-[200px] mt-2\">
            ";
        // line 98
        if ( !($context["logged"] ?? null)) {
            // line 99
            yield "              <li>
                <a href=\"";
            // line 100
            yield ($context["login"] ?? null);
            yield "\" class=\"flex items-center gap-3 px-4 py-2.5 text-gray-700 hover:bg-gray-50 transition-colors\">
                  <i class=\"fa-solid fa-right-to-bracket w-4\"></i>
                  ";
            // line 102
            yield ($context["text_login"] ?? null);
            yield "
                </a>
              </li>
              <li>
                <a href=\"";
            // line 106
            yield ($context["register"] ?? null);
            yield "\" class=\"flex items-center gap-3 px-4 py-2.5 text-gray-700 hover:bg-gray-50 transition-colors\">
                  <i class=\"fa-solid fa-user-plus w-4\"></i>
                  ";
            // line 108
            yield ($context["text_register"] ?? null);
            yield "
                </a>
              </li>
            ";
        } else {
            // line 112
            yield "              <li class=\"px-4 py-2 border-b border-gray-100\">
                <span class=\"text-xs text-gray-500 uppercase tracking-wide\">";
            // line 113
            yield ($context["text_account"] ?? null);
            yield "</span>
              </li>
              <li>
                <a href=\"";
            // line 116
            yield ($context["account"] ?? null);
            yield "\" class=\"flex items-center gap-3 px-4 py-2.5 text-gray-700 hover:bg-gray-50 transition-colors\">
                  <i class=\"fa-solid fa-user w-4\"></i>
                  ";
            // line 118
            yield ($context["text_account"] ?? null);
            yield "
                </a>
              </li>
              <li>
                <a href=\"";
            // line 122
            yield ($context["order"] ?? null);
            yield "\" class=\"flex items-center gap-3 px-4 py-2.5 text-gray-700 hover:bg-gray-50 transition-colors\">
                  <i class=\"fa-solid fa-box w-4\"></i>
                  ";
            // line 124
            yield ($context["text_order"] ?? null);
            yield "
                </a>
              </li>
              <li>
                <a href=\"";
            // line 128
            yield ($context["transaction"] ?? null);
            yield "\" class=\"flex items-center gap-3 px-4 py-2.5 text-gray-700 hover:bg-gray-50 transition-colors\">
                  <i class=\"fa-solid fa-credit-card w-4\"></i>
                  ";
            // line 130
            yield ($context["text_transaction"] ?? null);
            yield "
                </a>
              </li>
              <li>
                <a href=\"";
            // line 134
            yield ($context["download"] ?? null);
            yield "\" class=\"flex items-center gap-3 px-4 py-2.5 text-gray-700 hover:bg-gray-50 transition-colors\">
                  <i class=\"fa-solid fa-download w-4\"></i>
                  ";
            // line 136
            yield ($context["text_download"] ?? null);
            yield "
                </a>
              </li>
              <li class=\"border-t border-gray-100 mt-2 pt-2\">
                <a href=\"";
            // line 140
            yield ($context["logout"] ?? null);
            yield "\" class=\"flex items-center gap-3 px-4 py-2.5 text-red-600 hover:bg-red-50 transition-colors\">
                  <i class=\"fa-solid fa-right-from-bracket w-4\"></i>
                  ";
            // line 142
            yield ($context["text_logout"] ?? null);
            yield "
                </a>
              </li>
            ";
        }
        // line 146
        yield "          </ul>
        </div>

        <!-- Wishlist -->
        <a href=\"";
        // line 150
        yield ($context["wishlist"] ?? null);
        yield "\" id=\"wishlist-total\" class=\"btn-icon relative\" title=\"";
        yield ($context["text_wishlist"] ?? null);
        yield "\">
          <i class=\"fa-solid fa-heart\"></i>
        </a>

        <!-- Cart -->
        <div id=\"cart\">
          ";
        // line 156
        yield ($context["cart"] ?? null);
        yield "
        </div>
      </div>
    </div>

    <!-- Mobile Search (Hidden by default) -->
    <div id=\"mobile-search\" class=\"hidden pb-4 md:hidden\">
      ";
        // line 163
        yield ($context["search"] ?? null);
        yield "
    </div>
  </div>
</header>

<!-- Navigation -->
";
        // line 169
        yield ($context["menu"] ?? null);
        yield "

<!-- Main Content -->
<main class=\"flex-1\">
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "catalog/view/template/common/header.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  401 => 169,  392 => 163,  382 => 156,  371 => 150,  365 => 146,  358 => 142,  353 => 140,  346 => 136,  341 => 134,  334 => 130,  329 => 128,  322 => 124,  317 => 122,  310 => 118,  305 => 116,  299 => 113,  296 => 112,  289 => 108,  284 => 106,  277 => 102,  272 => 100,  269 => 99,  267 => 98,  247 => 81,  241 => 77,  235 => 74,  230 => 73,  222 => 70,  217 => 69,  215 => 68,  198 => 54,  193 => 52,  187 => 49,  183 => 48,  169 => 36,  160 => 34,  155 => 33,  144 => 31,  139 => 30,  130 => 28,  125 => 27,  112 => 25,  107 => 24,  101 => 22,  99 => 21,  94 => 19,  90 => 18,  85 => 16,  80 => 15,  74 => 13,  71 => 12,  65 => 10,  63 => 9,  59 => 8,  55 => 7,  45 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html dir=\"{{ direction }}\" lang=\"{{ lang }}\">
<head>
  <meta charset=\"UTF-8\"/>
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
  <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\">
  <title>{{ title }}</title>
  <base href=\"{{ base }}\"/>
  {% if description %}
    <meta name=\"description\" content=\"{{ description }}\"/>
  {% endif %}
  {% if keywords %}
    <meta name=\"keywords\" content=\"{{ keywords }}\"/>
  {% endif %}
  <script src=\"{{ jquery }}\" type=\"text/javascript\"></script>
  <link href=\"{{ icons }}\" rel=\"stylesheet\" type=\"text/css\"/>
  <link href=\"catalog/view/stylesheet/tailwind.css\" type=\"text/css\" rel=\"stylesheet\"/>
  <link href=\"{{ bootstrap }}\" type=\"text/css\" rel=\"stylesheet\" media=\"screen\"/>
  <link href=\"{{ stylesheet }}\" type=\"text/css\" rel=\"stylesheet\"/>
  <script src=\"catalog/view/javascript/common.js\" type=\"text/javascript\"></script>
  {% if icon %}
    <link rel=\"icon\" href=\"{{ icon }}\" type=\"image/png\">
  {% endif %}
  {% for style in styles %}
    <link href=\"{{ style.href }}\" type=\"text/css\" rel=\"{{ style.rel }}\" media=\"{{ style.media }}\"/>
  {% endfor %}
  {% for script in scripts %}
    <script src=\"{{ script.href }}\" type=\"text/javascript\"></script>
  {% endfor %}
  {% for link in links %}
    <link href=\"{{ link.href }}\" rel=\"{{ link.rel }}\"/>
  {% endfor %}
  {% for analytic in analytics %}
    {{ analytic }}
  {% endfor %}
</head>
<body class=\"bg-gray-50 font-sans text-gray-900 min-h-screen flex flex-col\">

<!-- Alerts Container -->
<div id=\"alert\" class=\"fixed top-4 right-4 z-[100] space-y-2 max-w-sm w-full pointer-events-none\">
</div>

<!-- Top Bar -->
<div class=\"bg-gray-900 text-gray-300 text-sm\">
  <div class=\"container-shop\">
    <div class=\"flex items-center justify-between py-2\">
      <div class=\"flex items-center gap-6\">
        {{ currency }}
        {{ language }}
      </div>
      <div class=\"flex items-center gap-6\">
        <a href=\"{{ contact }}\" class=\"hover:text-white transition-colors flex items-center gap-1.5\">
          <i class=\"fa-solid fa-phone text-xs\"></i>
          <span class=\"hidden sm:inline\">{{ telephone }}</span>
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Main Header -->
<header class=\"bg-white sticky top-0 z-50 border-b border-gray-100\">
  <div class=\"container-shop\">
    <div class=\"flex items-center gap-6 py-4\">
      
      <!-- Logo -->
      <div id=\"logo\" class=\"flex-shrink-0\">
        {% if logo %}
          <a href=\"{{ home }}\" class=\"block\">
            <img src=\"{{ logo }}\" alt=\"{{ name }}\" class=\"h-10 w-auto\"/>
          </a>
        {% else %}
          <a href=\"{{ home }}\" class=\"text-xl font-bold text-gray-900 hover:text-primary-600 transition-colors\">
            {{ name }}
          </a>
        {% endif %}
      </div>

      <!-- Search -->
      <div class=\"flex-1 max-w-xl hidden md:block\">
        {{ search }}
      </div>

      <!-- Actions -->
      <div class=\"flex items-center gap-2 ml-auto\">
        
        <!-- Mobile Search Toggle -->
        <button type=\"button\" id=\"mobile-search-toggle\" class=\"btn-icon md:hidden\">
          <i class=\"fa-solid fa-magnifying-glass\"></i>
        </button>

        <!-- Account Dropdown -->
        <div class=\"dropdown\">
          <button type=\"button\" class=\"btn-icon relative\" data-bs-toggle=\"dropdown\" aria-expanded=\"false\">
            <i class=\"fa-solid fa-user\"></i>
          </button>
          <ul class=\"dropdown-menu dropdown-menu-end bg-white rounded-xl shadow-lg border border-gray-100 py-2 min-w-[200px] mt-2\">
            {% if not logged %}
              <li>
                <a href=\"{{ login }}\" class=\"flex items-center gap-3 px-4 py-2.5 text-gray-700 hover:bg-gray-50 transition-colors\">
                  <i class=\"fa-solid fa-right-to-bracket w-4\"></i>
                  {{ text_login }}
                </a>
              </li>
              <li>
                <a href=\"{{ register }}\" class=\"flex items-center gap-3 px-4 py-2.5 text-gray-700 hover:bg-gray-50 transition-colors\">
                  <i class=\"fa-solid fa-user-plus w-4\"></i>
                  {{ text_register }}
                </a>
              </li>
            {% else %}
              <li class=\"px-4 py-2 border-b border-gray-100\">
                <span class=\"text-xs text-gray-500 uppercase tracking-wide\">{{ text_account }}</span>
              </li>
              <li>
                <a href=\"{{ account }}\" class=\"flex items-center gap-3 px-4 py-2.5 text-gray-700 hover:bg-gray-50 transition-colors\">
                  <i class=\"fa-solid fa-user w-4\"></i>
                  {{ text_account }}
                </a>
              </li>
              <li>
                <a href=\"{{ order }}\" class=\"flex items-center gap-3 px-4 py-2.5 text-gray-700 hover:bg-gray-50 transition-colors\">
                  <i class=\"fa-solid fa-box w-4\"></i>
                  {{ text_order }}
                </a>
              </li>
              <li>
                <a href=\"{{ transaction }}\" class=\"flex items-center gap-3 px-4 py-2.5 text-gray-700 hover:bg-gray-50 transition-colors\">
                  <i class=\"fa-solid fa-credit-card w-4\"></i>
                  {{ text_transaction }}
                </a>
              </li>
              <li>
                <a href=\"{{ download }}\" class=\"flex items-center gap-3 px-4 py-2.5 text-gray-700 hover:bg-gray-50 transition-colors\">
                  <i class=\"fa-solid fa-download w-4\"></i>
                  {{ text_download }}
                </a>
              </li>
              <li class=\"border-t border-gray-100 mt-2 pt-2\">
                <a href=\"{{ logout }}\" class=\"flex items-center gap-3 px-4 py-2.5 text-red-600 hover:bg-red-50 transition-colors\">
                  <i class=\"fa-solid fa-right-from-bracket w-4\"></i>
                  {{ text_logout }}
                </a>
              </li>
            {% endif %}
          </ul>
        </div>

        <!-- Wishlist -->
        <a href=\"{{ wishlist }}\" id=\"wishlist-total\" class=\"btn-icon relative\" title=\"{{ text_wishlist }}\">
          <i class=\"fa-solid fa-heart\"></i>
        </a>

        <!-- Cart -->
        <div id=\"cart\">
          {{ cart }}
        </div>
      </div>
    </div>

    <!-- Mobile Search (Hidden by default) -->
    <div id=\"mobile-search\" class=\"hidden pb-4 md:hidden\">
      {{ search }}
    </div>
  </div>
</header>

<!-- Navigation -->
{{ menu }}

<!-- Main Content -->
<main class=\"flex-1\">
", "catalog/view/template/common/header.twig", "C:\\xampp\\htdocs\\shop\\catalog\\view\\template\\common\\header.twig");
    }
}
