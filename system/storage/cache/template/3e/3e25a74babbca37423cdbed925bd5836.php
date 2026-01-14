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

/* catalog/view/template/common/pagination.twig */
class __TwigTemplate_eabd7a87465c8dd0d69fd3edfcf36f42 extends Template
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
        yield "<nav class=\"flex items-center justify-center my-8\">
  <ul class=\"flex items-center gap-1\">
    ";
        // line 3
        if (($context["first"] ?? null)) {
            // line 4
            yield "      <li>
        <a href=\"";
            // line 5
            yield ($context["first"] ?? null);
            yield "\" class=\"flex items-center justify-center w-10 h-10 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors\">
          <i class=\"fa-solid fa-angles-left text-xs\"></i>
        </a>
      </li>
    ";
        }
        // line 10
        yield "    ";
        if (($context["prev"] ?? null)) {
            // line 11
            yield "      <li>
        <a href=\"";
            // line 12
            yield ($context["prev"] ?? null);
            yield "\" class=\"flex items-center justify-center w-10 h-10 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors\">
          <i class=\"fa-solid fa-chevron-left text-xs\"></i>
        </a>
      </li>
    ";
        }
        // line 17
        yield "    
    ";
        // line 18
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["links"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["link"]) {
            // line 19
            yield "      ";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["link"], "page", [], "any", false, false, false, 19) == ($context["page"] ?? null))) {
                // line 20
                yield "        <li>
          <span class=\"flex items-center justify-center w-10 h-10 rounded-lg bg-primary-600 text-white font-medium\">
            ";
                // line 22
                yield CoreExtension::getAttribute($this->env, $this->source, $context["link"], "page", [], "any", false, false, false, 22);
                yield "
          </span>
        </li>
      ";
            } else {
                // line 26
                yield "        <li>
          <a href=\"";
                // line 27
                yield CoreExtension::getAttribute($this->env, $this->source, $context["link"], "href", [], "any", false, false, false, 27);
                yield "\" class=\"flex items-center justify-center w-10 h-10 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors font-medium\">
            ";
                // line 28
                yield CoreExtension::getAttribute($this->env, $this->source, $context["link"], "page", [], "any", false, false, false, 28);
                yield "
          </a>
        </li>
      ";
            }
            // line 32
            yield "    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['link'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 33
        yield "    
    ";
        // line 34
        if (($context["next"] ?? null)) {
            // line 35
            yield "      <li>
        <a href=\"";
            // line 36
            yield ($context["next"] ?? null);
            yield "\" class=\"flex items-center justify-center w-10 h-10 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors\">
          <i class=\"fa-solid fa-chevron-right text-xs\"></i>
        </a>
      </li>
    ";
        }
        // line 41
        yield "    ";
        if (($context["last"] ?? null)) {
            // line 42
            yield "      <li>
        <a href=\"";
            // line 43
            yield ($context["last"] ?? null);
            yield "\" class=\"flex items-center justify-center w-10 h-10 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors\">
          <i class=\"fa-solid fa-angles-right text-xs\"></i>
        </a>
      </li>
    ";
        }
        // line 48
        yield "  </ul>
</nav>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "catalog/view/template/common/pagination.twig";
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
        return array (  144 => 48,  136 => 43,  133 => 42,  130 => 41,  122 => 36,  119 => 35,  117 => 34,  114 => 33,  108 => 32,  101 => 28,  97 => 27,  94 => 26,  87 => 22,  83 => 20,  80 => 19,  76 => 18,  73 => 17,  65 => 12,  62 => 11,  59 => 10,  51 => 5,  48 => 4,  46 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<nav class=\"flex items-center justify-center my-8\">
  <ul class=\"flex items-center gap-1\">
    {% if first %}
      <li>
        <a href=\"{{ first }}\" class=\"flex items-center justify-center w-10 h-10 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors\">
          <i class=\"fa-solid fa-angles-left text-xs\"></i>
        </a>
      </li>
    {% endif %}
    {% if prev %}
      <li>
        <a href=\"{{ prev }}\" class=\"flex items-center justify-center w-10 h-10 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors\">
          <i class=\"fa-solid fa-chevron-left text-xs\"></i>
        </a>
      </li>
    {% endif %}
    
    {% for link in links %}
      {% if link.page == page %}
        <li>
          <span class=\"flex items-center justify-center w-10 h-10 rounded-lg bg-primary-600 text-white font-medium\">
            {{ link.page }}
          </span>
        </li>
      {% else %}
        <li>
          <a href=\"{{ link.href }}\" class=\"flex items-center justify-center w-10 h-10 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors font-medium\">
            {{ link.page }}
          </a>
        </li>
      {% endif %}
    {% endfor %}
    
    {% if next %}
      <li>
        <a href=\"{{ next }}\" class=\"flex items-center justify-center w-10 h-10 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors\">
          <i class=\"fa-solid fa-chevron-right text-xs\"></i>
        </a>
      </li>
    {% endif %}
    {% if last %}
      <li>
        <a href=\"{{ last }}\" class=\"flex items-center justify-center w-10 h-10 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors\">
          <i class=\"fa-solid fa-angles-right text-xs\"></i>
        </a>
      </li>
    {% endif %}
  </ul>
</nav>
", "catalog/view/template/common/pagination.twig", "C:\\xampp\\htdocs\\shop\\catalog\\view\\template\\common\\pagination.twig");
    }
}
