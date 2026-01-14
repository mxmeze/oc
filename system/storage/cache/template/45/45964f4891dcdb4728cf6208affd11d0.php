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

/* catalog/view/template/product/category.twig */
class __TwigTemplate_6fe67be0cc995f7a3cca2cd3f3f384f6 extends Template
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
        yield ($context["header"] ?? null);
        yield "
<div id=\"product-category\">
  <div class=\"container-shop py-8\">
    <!-- Breadcrumb -->
    <nav class=\"mb-6\">
      <ol class=\"flex items-center gap-2 text-sm flex-wrap\">
        ";
        // line 7
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["breadcrumbs"] ?? null));
        $context['loop'] = [
          'parent' => $context['_parent'],
          'index0' => 0,
          'index'  => 1,
          'first'  => true,
        ];
        if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
            $length = count($context['_seq']);
            $context['loop']['revindex0'] = $length - 1;
            $context['loop']['revindex'] = $length;
            $context['loop']['length'] = $length;
            $context['loop']['last'] = 1 === $length;
        }
        foreach ($context['_seq'] as $context["_key"] => $context["breadcrumb"]) {
            // line 8
            yield "          <li class=\"flex items-center gap-2\">
            ";
            // line 9
            if ( !CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 9)) {
                // line 10
                yield "              <a href=\"";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["breadcrumb"], "href", [], "any", false, false, false, 10);
                yield "\" class=\"text-gray-500 hover:text-primary-600 transition-colors\">";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["breadcrumb"], "text", [], "any", false, false, false, 10);
                yield "</a>
              <i class=\"fa-solid fa-chevron-right text-gray-300 text-xs\"></i>
            ";
            } else {
                // line 13
                yield "              <span class=\"text-gray-900 font-medium\">";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["breadcrumb"], "text", [], "any", false, false, false, 13);
                yield "</span>
            ";
            }
            // line 15
            yield "          </li>
        ";
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['breadcrumb'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 17
        yield "      </ol>
    </nav>

    <div class=\"flex flex-col lg:flex-row gap-8\">
      <!-- Sidebar -->
      ";
        // line 22
        if (($context["column_left"] ?? null)) {
            // line 23
            yield "        <aside class=\"w-full lg:w-64 flex-shrink-0\">
          ";
            // line 24
            yield ($context["column_left"] ?? null);
            yield "
        </aside>
      ";
        }
        // line 27
        yield "
      <!-- Main Content -->
      <div id=\"content\" class=\"flex-1 min-w-0\">
        ";
        // line 30
        yield ($context["content_top"] ?? null);
        yield "
        
        <!-- Category Header -->
        <div class=\"mb-8\">
          <h1 class=\"text-3xl font-bold text-gray-900 mb-4\">";
        // line 34
        yield ($context["heading_title"] ?? null);
        yield "</h1>
          
          ";
        // line 36
        if ((($context["image"] ?? null) || ($context["description"] ?? null))) {
            // line 37
            yield "            <div class=\"card p-6 flex flex-col md:flex-row gap-6\">
              ";
            // line 38
            if (($context["image"] ?? null)) {
                // line 39
                yield "                <div class=\"flex-shrink-0\">
                  <img src=\"";
                // line 40
                yield ($context["image"] ?? null);
                yield "\" alt=\"";
                yield ($context["heading_title"] ?? null);
                yield "\" class=\"w-32 h-32 object-cover rounded-xl\"/>
                </div>
              ";
            }
            // line 43
            yield "              ";
            if (($context["description"] ?? null)) {
                // line 44
                yield "                <div class=\"text-gray-600 prose prose-sm max-w-none\">";
                yield ($context["description"] ?? null);
                yield "</div>
              ";
            }
            // line 46
            yield "            </div>
          ";
        }
        // line 48
        yield "        </div>

        <!-- Subcategories -->
        ";
        // line 51
        if (($context["categories"] ?? null)) {
            // line 52
            yield "          <div class=\"mb-8\">
            <h2 class=\"text-lg font-semibold text-gray-900 mb-4\">";
            // line 53
            yield ($context["text_refine"] ?? null);
            yield "</h2>
            <div class=\"flex flex-wrap gap-2\">
              ";
            // line 55
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["categories"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["category"]) {
                // line 56
                yield "                <a href=\"";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["category"], "href", [], "any", false, false, false, 56);
                yield "\" class=\"px-4 py-2 bg-gray-100 hover:bg-primary-50 hover:text-primary-600 rounded-full text-sm font-medium transition-colors\">
                  ";
                // line 57
                yield CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 57);
                yield "
                </a>
              ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['category'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 60
            yield "            </div>
          </div>
        ";
        }
        // line 63
        yield "
        <!-- Products -->
        ";
        // line 65
        if (($context["products"] ?? null)) {
            // line 66
            yield "          <!-- Toolbar -->
          <div class=\"flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6\">
            <div class=\"flex items-center gap-4\">
              <a href=\"";
            // line 69
            yield ($context["compare"] ?? null);
            yield "\" id=\"compare-total\" class=\"text-sm text-gray-600 hover:text-primary-600 transition-colors flex items-center gap-2\">
                <i class=\"fa-solid fa-arrow-right-arrow-left\"></i>
                ";
            // line 71
            yield ($context["text_compare"] ?? null);
            yield "
              </a>
              
              <div class=\"hidden sm:flex items-center gap-1 border border-gray-200 rounded-lg p-1\">
                <button type=\"button\" id=\"button-grid\" class=\"p-2 rounded text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors\" title=\"";
            // line 75
            yield ($context["button_grid"] ?? null);
            yield "\">
                  <i class=\"fa-solid fa-grip\"></i>
                </button>
                <button type=\"button\" id=\"button-list\" class=\"p-2 rounded text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors\" title=\"";
            // line 78
            yield ($context["button_list"] ?? null);
            yield "\">
                  <i class=\"fa-solid fa-list\"></i>
                </button>
              </div>
            </div>
            
            <div class=\"flex items-center gap-4\">
              <div class=\"flex items-center gap-2\">
                <label for=\"input-sort\" class=\"text-sm text-gray-600 whitespace-nowrap\">";
            // line 86
            yield ($context["text_sort"] ?? null);
            yield "</label>
                <select id=\"input-sort\" class=\"form-select py-2 text-sm min-w-[180px]\" onchange=\"location = this.value;\">
                  ";
            // line 88
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable($context["sorts"]);
            foreach ($context['_seq'] as $context["_key"] => $context["sorts"]) {
                // line 89
                yield "                    <option value=\"";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["sorts"], "href", [], "any", false, false, false, 89);
                yield "\"";
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["sorts"], "value", [], "any", false, false, false, 89) == Twig\Extension\CoreExtension::sprintf("%s-%s", ($context["sort"] ?? null), ($context["order"] ?? null)))) {
                    yield " selected";
                }
                yield ">";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["sorts"], "text", [], "any", false, false, false, 89);
                yield "</option>
                  ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['sorts'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 91
            yield "                </select>
              </div>
              
              <div class=\"flex items-center gap-2\">
                <label for=\"input-limit\" class=\"text-sm text-gray-600 whitespace-nowrap\">";
            // line 95
            yield ($context["text_limit"] ?? null);
            yield "</label>
                <select id=\"input-limit\" class=\"form-select py-2 text-sm\" onchange=\"location = this.value;\">
                  ";
            // line 97
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable($context["limits"]);
            foreach ($context['_seq'] as $context["_key"] => $context["limits"]) {
                // line 98
                yield "                    <option value=\"";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["limits"], "href", [], "any", false, false, false, 98);
                yield "\"";
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["limits"], "value", [], "any", false, false, false, 98) == ($context["limit"] ?? null))) {
                    yield " selected";
                }
                yield ">";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["limits"], "text", [], "any", false, false, false, 98);
                yield "</option>
                  ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['limits'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 100
            yield "                </select>
              </div>
            </div>
          </div>

          <!-- Product Grid -->
          <div id=\"product-list\" class=\"grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 lg:gap-6\">
            ";
            // line 107
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["products"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
                // line 108
                yield "              ";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["product"], "thumb", [], "any", false, false, false, 108);
                yield "
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['product'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 110
            yield "          </div>

          <!-- Pagination -->
          ";
            // line 113
            yield ($context["pagination"] ?? null);
            yield "
        ";
        } else {
            // line 115
            yield "          <div class=\"card p-12 text-center\">
            <div class=\"w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4\">
              <i class=\"fa-solid fa-box-open text-3xl text-gray-400\"></i>
            </div>
            <p class=\"text-gray-600\">";
            // line 119
            yield ($context["text_no_results"] ?? null);
            yield "</p>
          </div>
        ";
        }
        // line 122
        yield "        
        ";
        // line 123
        yield ($context["content_bottom"] ?? null);
        yield "
      </div>

      ";
        // line 126
        if (($context["column_right"] ?? null)) {
            // line 127
            yield "        <aside class=\"w-full lg:w-64 flex-shrink-0\">
          ";
            // line 128
            yield ($context["column_right"] ?? null);
            yield "
        </aside>
      ";
        }
        // line 131
        yield "    </div>
  </div>
</div>
";
        // line 134
        yield ($context["footer"] ?? null);
        yield "
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "catalog/view/template/product/category.twig";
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
        return array (  370 => 134,  365 => 131,  359 => 128,  356 => 127,  354 => 126,  348 => 123,  345 => 122,  339 => 119,  333 => 115,  328 => 113,  323 => 110,  314 => 108,  310 => 107,  301 => 100,  286 => 98,  282 => 97,  277 => 95,  271 => 91,  256 => 89,  252 => 88,  247 => 86,  236 => 78,  230 => 75,  223 => 71,  218 => 69,  213 => 66,  211 => 65,  207 => 63,  202 => 60,  193 => 57,  188 => 56,  184 => 55,  179 => 53,  176 => 52,  174 => 51,  169 => 48,  165 => 46,  159 => 44,  156 => 43,  148 => 40,  145 => 39,  143 => 38,  140 => 37,  138 => 36,  133 => 34,  126 => 30,  121 => 27,  115 => 24,  112 => 23,  110 => 22,  103 => 17,  88 => 15,  82 => 13,  73 => 10,  71 => 9,  68 => 8,  51 => 7,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{{ header }}
<div id=\"product-category\">
  <div class=\"container-shop py-8\">
    <!-- Breadcrumb -->
    <nav class=\"mb-6\">
      <ol class=\"flex items-center gap-2 text-sm flex-wrap\">
        {% for breadcrumb in breadcrumbs %}
          <li class=\"flex items-center gap-2\">
            {% if not loop.last %}
              <a href=\"{{ breadcrumb.href }}\" class=\"text-gray-500 hover:text-primary-600 transition-colors\">{{ breadcrumb.text }}</a>
              <i class=\"fa-solid fa-chevron-right text-gray-300 text-xs\"></i>
            {% else %}
              <span class=\"text-gray-900 font-medium\">{{ breadcrumb.text }}</span>
            {% endif %}
          </li>
        {% endfor %}
      </ol>
    </nav>

    <div class=\"flex flex-col lg:flex-row gap-8\">
      <!-- Sidebar -->
      {% if column_left %}
        <aside class=\"w-full lg:w-64 flex-shrink-0\">
          {{ column_left }}
        </aside>
      {% endif %}

      <!-- Main Content -->
      <div id=\"content\" class=\"flex-1 min-w-0\">
        {{ content_top }}
        
        <!-- Category Header -->
        <div class=\"mb-8\">
          <h1 class=\"text-3xl font-bold text-gray-900 mb-4\">{{ heading_title }}</h1>
          
          {% if image or description %}
            <div class=\"card p-6 flex flex-col md:flex-row gap-6\">
              {% if image %}
                <div class=\"flex-shrink-0\">
                  <img src=\"{{ image }}\" alt=\"{{ heading_title }}\" class=\"w-32 h-32 object-cover rounded-xl\"/>
                </div>
              {% endif %}
              {% if description %}
                <div class=\"text-gray-600 prose prose-sm max-w-none\">{{ description }}</div>
              {% endif %}
            </div>
          {% endif %}
        </div>

        <!-- Subcategories -->
        {% if categories %}
          <div class=\"mb-8\">
            <h2 class=\"text-lg font-semibold text-gray-900 mb-4\">{{ text_refine }}</h2>
            <div class=\"flex flex-wrap gap-2\">
              {% for category in categories %}
                <a href=\"{{ category.href }}\" class=\"px-4 py-2 bg-gray-100 hover:bg-primary-50 hover:text-primary-600 rounded-full text-sm font-medium transition-colors\">
                  {{ category.name }}
                </a>
              {% endfor %}
            </div>
          </div>
        {% endif %}

        <!-- Products -->
        {% if products %}
          <!-- Toolbar -->
          <div class=\"flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6\">
            <div class=\"flex items-center gap-4\">
              <a href=\"{{ compare }}\" id=\"compare-total\" class=\"text-sm text-gray-600 hover:text-primary-600 transition-colors flex items-center gap-2\">
                <i class=\"fa-solid fa-arrow-right-arrow-left\"></i>
                {{ text_compare }}
              </a>
              
              <div class=\"hidden sm:flex items-center gap-1 border border-gray-200 rounded-lg p-1\">
                <button type=\"button\" id=\"button-grid\" class=\"p-2 rounded text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors\" title=\"{{ button_grid }}\">
                  <i class=\"fa-solid fa-grip\"></i>
                </button>
                <button type=\"button\" id=\"button-list\" class=\"p-2 rounded text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors\" title=\"{{ button_list }}\">
                  <i class=\"fa-solid fa-list\"></i>
                </button>
              </div>
            </div>
            
            <div class=\"flex items-center gap-4\">
              <div class=\"flex items-center gap-2\">
                <label for=\"input-sort\" class=\"text-sm text-gray-600 whitespace-nowrap\">{{ text_sort }}</label>
                <select id=\"input-sort\" class=\"form-select py-2 text-sm min-w-[180px]\" onchange=\"location = this.value;\">
                  {% for sorts in sorts %}
                    <option value=\"{{ sorts.href }}\"{% if sorts.value == '%s-%s'|format(sort, order) %} selected{% endif %}>{{ sorts.text }}</option>
                  {% endfor %}
                </select>
              </div>
              
              <div class=\"flex items-center gap-2\">
                <label for=\"input-limit\" class=\"text-sm text-gray-600 whitespace-nowrap\">{{ text_limit }}</label>
                <select id=\"input-limit\" class=\"form-select py-2 text-sm\" onchange=\"location = this.value;\">
                  {% for limits in limits %}
                    <option value=\"{{ limits.href }}\"{% if limits.value == limit %} selected{% endif %}>{{ limits.text }}</option>
                  {% endfor %}
                </select>
              </div>
            </div>
          </div>

          <!-- Product Grid -->
          <div id=\"product-list\" class=\"grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 lg:gap-6\">
            {% for product in products %}
              {{ product.thumb }}
            {% endfor %}
          </div>

          <!-- Pagination -->
          {{ pagination }}
        {% else %}
          <div class=\"card p-12 text-center\">
            <div class=\"w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4\">
              <i class=\"fa-solid fa-box-open text-3xl text-gray-400\"></i>
            </div>
            <p class=\"text-gray-600\">{{ text_no_results }}</p>
          </div>
        {% endif %}
        
        {{ content_bottom }}
      </div>

      {% if column_right %}
        <aside class=\"w-full lg:w-64 flex-shrink-0\">
          {{ column_right }}
        </aside>
      {% endif %}
    </div>
  </div>
</div>
{{ footer }}
", "catalog/view/template/product/category.twig", "C:\\xampp\\htdocs\\shop\\catalog\\view\\template\\product\\category.twig");
    }
}
