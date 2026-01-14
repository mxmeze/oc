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

/* catalog/view/template/common/currency.twig */
class __TwigTemplate_c128d7d483e6cb2b63dde5d32525508b extends Template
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
  <button type=\"button\" class=\"flex items-center gap-1 text-sm hover:text-white transition-colors\" data-bs-toggle=\"dropdown\">
    <strong>";
        // line 3
        yield ($context["code"] ?? null);
        yield "</strong>
    <i class=\"fa-solid fa-chevron-down text-[10px] opacity-50\"></i>
  </button>
  <ul class=\"dropdown-menu bg-white rounded-xl shadow-lg border border-gray-100 py-2 min-w-[120px] mt-2\">
    ";
        // line 7
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["currencies"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["currency"]) {
            // line 8
            yield "      <li>
        <a href=\"";
            // line 9
            yield CoreExtension::getAttribute($this->env, $this->source, $context["currency"], "href", [], "any", false, false, false, 9);
            yield "\" class=\"flex items-center gap-2 px-4 py-2 text-gray-700 hover:bg-gray-50 transition-colors ";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["currency"], "code", [], "any", false, false, false, 9) == ($context["code"] ?? null))) {
                yield "text-primary-600 font-medium";
            }
            yield "\">
          ";
            // line 10
            yield CoreExtension::getAttribute($this->env, $this->source, $context["currency"], "symbol_left", [], "any", false, false, false, 10);
            yield CoreExtension::getAttribute($this->env, $this->source, $context["currency"], "symbol_right", [], "any", false, false, false, 10);
            yield " ";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["currency"], "code", [], "any", false, false, false, 10);
            yield "
        </a>
      </li>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['currency'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 14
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
        return "catalog/view/template/common/currency.twig";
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
        return array (  81 => 14,  68 => 10,  60 => 9,  57 => 8,  53 => 7,  46 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<div class=\"dropdown\">
  <button type=\"button\" class=\"flex items-center gap-1 text-sm hover:text-white transition-colors\" data-bs-toggle=\"dropdown\">
    <strong>{{ code }}</strong>
    <i class=\"fa-solid fa-chevron-down text-[10px] opacity-50\"></i>
  </button>
  <ul class=\"dropdown-menu bg-white rounded-xl shadow-lg border border-gray-100 py-2 min-w-[120px] mt-2\">
    {% for currency in currencies %}
      <li>
        <a href=\"{{ currency.href }}\" class=\"flex items-center gap-2 px-4 py-2 text-gray-700 hover:bg-gray-50 transition-colors {% if currency.code == code %}text-primary-600 font-medium{% endif %}\">
          {{ currency.symbol_left }}{{ currency.symbol_right }} {{ currency.code }}
        </a>
      </li>
    {% endfor %}
  </ul>
</div>
", "catalog/view/template/common/currency.twig", "C:\\xampp\\htdocs\\shop\\catalog\\view\\template\\common\\currency.twig");
    }
}
