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

/* catalog/view/template/common/language.twig */
class __TwigTemplate_01eaafff6fd3c4e9b4b6cdf70b6de464 extends Template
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
        yield "<div class=\"dropdown\">
  <button type=\"button\" class=\"flex items-center gap-2 text-sm hover:text-white transition-colors\" data-bs-toggle=\"dropdown\">
    <img src=\"";
        // line 3
        yield ($context["code"] ?? null);
        yield "\" alt=\"";
        yield ($context["name"] ?? null);
        yield "\" class=\"w-5 h-auto rounded-sm\"/>
    <span class=\"hidden sm:inline\">";
        // line 4
        yield ($context["name"] ?? null);
        yield "</span>
    <i class=\"fa-solid fa-chevron-down text-[10px] opacity-50\"></i>
  </button>
  <ul class=\"dropdown-menu bg-white rounded-xl shadow-lg border border-gray-100 py-2 min-w-[150px] mt-2\">
    ";
        // line 8
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["languages"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["language"]) {
            // line 9
            yield "      <li>
        <a href=\"";
            // line 10
            yield CoreExtension::getAttribute($this->env, $this->source, $context["language"], "href", [], "any", false, false, false, 10);
            yield "\" class=\"flex items-center gap-3 px-4 py-2 text-gray-700 hover:bg-gray-50 transition-colors ";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["language"], "code", [], "any", false, false, false, 10) == ($context["code"] ?? null))) {
                yield "text-primary-600 font-medium";
            }
            yield "\">
          <img src=\"";
            // line 11
            yield CoreExtension::getAttribute($this->env, $this->source, $context["language"], "code", [], "any", false, false, false, 11);
            yield "\" alt=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["language"], "name", [], "any", false, false, false, 11);
            yield "\" class=\"w-5 h-auto rounded-sm\"/>
          ";
            // line 12
            yield CoreExtension::getAttribute($this->env, $this->source, $context["language"], "name", [], "any", false, false, false, 12);
            yield "
        </a>
      </li>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['language'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 16
        yield "  </ul>
</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "catalog/view/template/common/language.twig";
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
        return array (  90 => 16,  80 => 12,  74 => 11,  66 => 10,  63 => 9,  59 => 8,  52 => 4,  46 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<div class=\"dropdown\">
  <button type=\"button\" class=\"flex items-center gap-2 text-sm hover:text-white transition-colors\" data-bs-toggle=\"dropdown\">
    <img src=\"{{ code }}\" alt=\"{{ name }}\" class=\"w-5 h-auto rounded-sm\"/>
    <span class=\"hidden sm:inline\">{{ name }}</span>
    <i class=\"fa-solid fa-chevron-down text-[10px] opacity-50\"></i>
  </button>
  <ul class=\"dropdown-menu bg-white rounded-xl shadow-lg border border-gray-100 py-2 min-w-[150px] mt-2\">
    {% for language in languages %}
      <li>
        <a href=\"{{ language.href }}\" class=\"flex items-center gap-3 px-4 py-2 text-gray-700 hover:bg-gray-50 transition-colors {% if language.code == code %}text-primary-600 font-medium{% endif %}\">
          <img src=\"{{ language.code }}\" alt=\"{{ language.name }}\" class=\"w-5 h-auto rounded-sm\"/>
          {{ language.name }}
        </a>
      </li>
    {% endfor %}
  </ul>
</div>
", "catalog/view/template/common/language.twig", "C:\\xampp\\htdocs\\shop\\catalog\\view\\template\\common\\language.twig");
    }
}
