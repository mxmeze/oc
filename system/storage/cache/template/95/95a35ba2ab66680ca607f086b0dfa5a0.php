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

/* catalog/view/template/common/menu.twig */
class __TwigTemplate_002bc1eac050a1efc99c9ca9f10c5b36 extends Template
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
        if (($context["categories"] ?? null)) {
            // line 2
            yield "<nav class=\"bg-white border-b border-gray-100\">
  <div class=\"container-shop\">
    <div class=\"flex items-center\">
      <!-- Mobile Menu Toggle -->
      <button type=\"button\" class=\"lg:hidden p-2 -ml-2 text-gray-600 hover:text-gray-900\" data-bs-toggle=\"collapse\" data-bs-target=\"#navbar-menu\">
        <i class=\"fa-solid fa-bars text-xl\"></i>
      </button>

      <!-- Desktop Navigation -->
      <div id=\"navbar-menu\" class=\"collapse navbar-collapse lg:!flex\">
        <ul class=\"flex flex-col lg:flex-row lg:items-center py-2 lg:py-0\">
          ";
            // line 13
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["categories"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["category"]) {
                // line 14
                yield "            ";
                if (CoreExtension::getAttribute($this->env, $this->source, $context["category"], "children", [], "any", false, false, false, 14)) {
                    // line 15
                    yield "              ";
                    $context["total"] = Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["category"], "children", [], "any", false, false, false, 15));
                    // line 16
                    yield "              ";
                    if ((($context["total"] ?? null) > 20)) {
                        // line 17
                        yield "                ";
                        $context["batch"] = Twig\Extension\CoreExtension::round((($context["total"] ?? null) / 4), 0, "ceil");
                        // line 18
                        yield "                ";
                        $context["column"] = 4;
                        // line 19
                        yield "              ";
                    } else {
                        // line 20
                        yield "                ";
                        $context["batch"] = 5;
                        // line 21
                        yield "                ";
                        $context["column"] = Twig\Extension\CoreExtension::round((($context["total"] ?? null) / 5), 0, "ceil");
                        // line 22
                        yield "              ";
                    }
                    // line 23
                    yield "              <li class=\"nav-item dropdown group relative\">
                <a href=\"";
                    // line 24
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["category"], "href", [], "any", false, false, false, 24);
                    yield "\" class=\"flex items-center gap-1.5 px-4 py-3 text-gray-700 hover:text-primary-600 font-medium transition-colors\" data-bs-toggle=\"dropdown\">
                  ";
                    // line 25
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 25);
                    yield "
                  <i class=\"fa-solid fa-chevron-down text-[10px] opacity-50 group-hover:opacity-100 transition-opacity\"></i>
                </a>
                <div class=\"dropdown-menu lg:absolute lg:left-0 lg:top-full bg-white lg:shadow-lg lg:rounded-xl lg:border border-gray-100 p-4 min-w-[500px]\">
                  <div class=\"grid grid-cols-1 lg:grid-cols-";
                    // line 29
                    yield ($context["column"] ?? null);
                    yield " gap-4\">
                    ";
                    // line 30
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::batch(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "children", [], "any", false, false, false, 30), ($context["batch"] ?? null)));
                    foreach ($context['_seq'] as $context["_key"] => $context["children"]) {
                        // line 31
                        yield "                      <ul class=\"space-y-1\">
                        ";
                        // line 32
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable($context["children"]);
                        foreach ($context['_seq'] as $context["_key"] => $context["child"]) {
                            // line 33
                            yield "                          <li>
                            <a href=\"";
                            // line 34
                            yield CoreExtension::getAttribute($this->env, $this->source, $context["child"], "href", [], "any", false, false, false, 34);
                            yield "\" class=\"block px-3 py-2 text-gray-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-colors text-sm\">
                              ";
                            // line 35
                            yield CoreExtension::getAttribute($this->env, $this->source, $context["child"], "name", [], "any", false, false, false, 35);
                            yield "
                            </a>
                          </li>
                        ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_key'], $context['child'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 39
                        yield "                      </ul>
                    ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['children'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 41
                    yield "                  </div>
                  <div class=\"mt-4 pt-4 border-t border-gray-100\">
                    <a href=\"";
                    // line 43
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["category"], "href", [], "any", false, false, false, 43);
                    yield "\" class=\"inline-flex items-center gap-2 text-primary-600 hover:text-primary-700 font-medium text-sm\">
                      ";
                    // line 44
                    yield ($context["text_all"] ?? null);
                    yield " ";
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 44);
                    yield "
                      <i class=\"fa-solid fa-arrow-right text-xs\"></i>
                    </a>
                  </div>
                </div>
              </li>
            ";
                } else {
                    // line 51
                    yield "              <li class=\"nav-item\">
                <a href=\"";
                    // line 52
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["category"], "href", [], "any", false, false, false, 52);
                    yield "\" class=\"block px-4 py-3 text-gray-700 hover:text-primary-600 font-medium transition-colors\">
                  ";
                    // line 53
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 53);
                    yield "
                </a>
              </li>
            ";
                }
                // line 57
                yield "          ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['category'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 58
            yield "        </ul>
      </div>
    </div>
  </div>
</nav>
";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "catalog/view/template/common/menu.twig";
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
        return array (  181 => 58,  175 => 57,  168 => 53,  164 => 52,  161 => 51,  149 => 44,  145 => 43,  141 => 41,  134 => 39,  124 => 35,  120 => 34,  117 => 33,  113 => 32,  110 => 31,  106 => 30,  102 => 29,  95 => 25,  91 => 24,  88 => 23,  85 => 22,  82 => 21,  79 => 20,  76 => 19,  73 => 18,  70 => 17,  67 => 16,  64 => 15,  61 => 14,  57 => 13,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% if categories %}
<nav class=\"bg-white border-b border-gray-100\">
  <div class=\"container-shop\">
    <div class=\"flex items-center\">
      <!-- Mobile Menu Toggle -->
      <button type=\"button\" class=\"lg:hidden p-2 -ml-2 text-gray-600 hover:text-gray-900\" data-bs-toggle=\"collapse\" data-bs-target=\"#navbar-menu\">
        <i class=\"fa-solid fa-bars text-xl\"></i>
      </button>

      <!-- Desktop Navigation -->
      <div id=\"navbar-menu\" class=\"collapse navbar-collapse lg:!flex\">
        <ul class=\"flex flex-col lg:flex-row lg:items-center py-2 lg:py-0\">
          {% for category in categories %}
            {% if category.children %}
              {% set total = category.children|length %}
              {% if total > 20 %}
                {% set batch = (total / 4)|round(0, 'ceil') %}
                {% set column = 4 %}
              {% else %}
                {% set batch = 5 %}
                {% set column = (total / 5)|round(0, 'ceil') %}
              {% endif %}
              <li class=\"nav-item dropdown group relative\">
                <a href=\"{{ category.href }}\" class=\"flex items-center gap-1.5 px-4 py-3 text-gray-700 hover:text-primary-600 font-medium transition-colors\" data-bs-toggle=\"dropdown\">
                  {{ category.name }}
                  <i class=\"fa-solid fa-chevron-down text-[10px] opacity-50 group-hover:opacity-100 transition-opacity\"></i>
                </a>
                <div class=\"dropdown-menu lg:absolute lg:left-0 lg:top-full bg-white lg:shadow-lg lg:rounded-xl lg:border border-gray-100 p-4 min-w-[500px]\">
                  <div class=\"grid grid-cols-1 lg:grid-cols-{{ column }} gap-4\">
                    {% for children in category.children|batch(batch) %}
                      <ul class=\"space-y-1\">
                        {% for child in children %}
                          <li>
                            <a href=\"{{ child.href }}\" class=\"block px-3 py-2 text-gray-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-colors text-sm\">
                              {{ child.name }}
                            </a>
                          </li>
                        {% endfor %}
                      </ul>
                    {% endfor %}
                  </div>
                  <div class=\"mt-4 pt-4 border-t border-gray-100\">
                    <a href=\"{{ category.href }}\" class=\"inline-flex items-center gap-2 text-primary-600 hover:text-primary-700 font-medium text-sm\">
                      {{ text_all }} {{ category.name }}
                      <i class=\"fa-solid fa-arrow-right text-xs\"></i>
                    </a>
                  </div>
                </div>
              </li>
            {% else %}
              <li class=\"nav-item\">
                <a href=\"{{ category.href }}\" class=\"block px-4 py-3 text-gray-700 hover:text-primary-600 font-medium transition-colors\">
                  {{ category.name }}
                </a>
              </li>
            {% endif %}
          {% endfor %}
        </ul>
      </div>
    </div>
  </div>
</nav>
{% endif %}
", "catalog/view/template/common/menu.twig", "C:\\xampp\\htdocs\\shop\\catalog\\view\\template\\common\\menu.twig");
    }
}
