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

/* catalog/view/template/common/footer.twig */
class __TwigTemplate_a9f16eabb1eb76d8d2295fef732a8811 extends Template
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
        yield "</main>

<!-- Footer -->
<footer class=\"bg-gray-900 text-gray-400 mt-auto\">
  <!-- Main Footer -->
  <div class=\"container-shop py-12\">
    <div class=\"grid grid-cols-2 md:grid-cols-4 gap-8\">
      
      <!-- Information -->
      ";
        // line 10
        if ((($context["informations"] ?? null) || ($context["blog"] ?? null))) {
            // line 11
            yield "      <div>
        <h3 class=\"text-white font-semibold mb-4\">";
            // line 12
            yield ($context["text_information"] ?? null);
            yield "</h3>
        <ul class=\"space-y-2.5\">
          ";
            // line 14
            if (($context["blog"] ?? null)) {
                // line 15
                yield "            <li><a href=\"";
                yield ($context["blog"] ?? null);
                yield "\" class=\"hover:text-white transition-colors\">";
                yield ($context["text_blog"] ?? null);
                yield "</a></li>
          ";
            }
            // line 17
            yield "          ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["informations"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["information"]) {
                // line 18
                yield "            <li><a href=\"";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["information"], "href", [], "any", false, false, false, 18);
                yield "\" class=\"hover:text-white transition-colors\">";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["information"], "title", [], "any", false, false, false, 18);
                yield "</a></li>
          ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['information'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 20
            yield "        </ul>
      </div>
      ";
        }
        // line 23
        yield "
      <!-- Customer Service -->
      <div>
        <h3 class=\"text-white font-semibold mb-4\">";
        // line 26
        yield ($context["text_service"] ?? null);
        yield "</h3>
        <ul class=\"space-y-2.5\">
          <li><a href=\"";
        // line 28
        yield ($context["contact"] ?? null);
        yield "\" class=\"hover:text-white transition-colors\">";
        yield ($context["text_contact"] ?? null);
        yield "</a></li>
          <li><a href=\"";
        // line 29
        yield ($context["return"] ?? null);
        yield "\" class=\"hover:text-white transition-colors\">";
        yield ($context["text_return"] ?? null);
        yield "</a></li>
          ";
        // line 30
        if (($context["gdpr"] ?? null)) {
            // line 31
            yield "            <li><a href=\"";
            yield ($context["gdpr"] ?? null);
            yield "\" class=\"hover:text-white transition-colors\">";
            yield ($context["text_gdpr"] ?? null);
            yield "</a></li>
          ";
        }
        // line 33
        yield "          <li><a href=\"";
        yield ($context["sitemap"] ?? null);
        yield "\" class=\"hover:text-white transition-colors\">";
        yield ($context["text_sitemap"] ?? null);
        yield "</a></li>
        </ul>
      </div>

      <!-- Extras -->
      <div>
        <h3 class=\"text-white font-semibold mb-4\">";
        // line 39
        yield ($context["text_extra"] ?? null);
        yield "</h3>
        <ul class=\"space-y-2.5\">
          <li><a href=\"";
        // line 41
        yield ($context["manufacturer"] ?? null);
        yield "\" class=\"hover:text-white transition-colors\">";
        yield ($context["text_manufacturer"] ?? null);
        yield "</a></li>
          ";
        // line 42
        if (($context["affiliate"] ?? null)) {
            // line 43
            yield "            <li><a href=\"";
            yield ($context["affiliate"] ?? null);
            yield "\" class=\"hover:text-white transition-colors\">";
            yield ($context["text_affiliate"] ?? null);
            yield "</a></li>
          ";
        }
        // line 45
        yield "          <li><a href=\"";
        yield ($context["special"] ?? null);
        yield "\" class=\"hover:text-white transition-colors\">";
        yield ($context["text_special"] ?? null);
        yield "</a></li>
        </ul>
      </div>

      <!-- Account -->
      <div>
        <h3 class=\"text-white font-semibold mb-4\">";
        // line 51
        yield ($context["text_account"] ?? null);
        yield "</h3>
        <ul class=\"space-y-2.5\">
          <li><a href=\"";
        // line 53
        yield ($context["account"] ?? null);
        yield "\" class=\"hover:text-white transition-colors\">";
        yield ($context["text_account"] ?? null);
        yield "</a></li>
          <li><a href=\"";
        // line 54
        yield ($context["order"] ?? null);
        yield "\" class=\"hover:text-white transition-colors\">";
        yield ($context["text_order"] ?? null);
        yield "</a></li>
          <li><a href=\"";
        // line 55
        yield ($context["wishlist"] ?? null);
        yield "\" class=\"hover:text-white transition-colors\">";
        yield ($context["text_wishlist"] ?? null);
        yield "</a></li>
          <li><a href=\"";
        // line 56
        yield ($context["newsletter"] ?? null);
        yield "\" class=\"hover:text-white transition-colors\">";
        yield ($context["text_newsletter"] ?? null);
        yield "</a></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Bottom Footer -->
  <div class=\"border-t border-gray-800\">
    <div class=\"container-shop py-6\">
      <div class=\"flex flex-col md:flex-row items-center justify-between gap-4\">
        <p class=\"text-sm\">";
        // line 66
        yield ($context["powered"] ?? null);
        yield "</p>
        <div class=\"flex items-center gap-4\">
          <i class=\"fa-brands fa-cc-visa text-2xl opacity-50\"></i>
          <i class=\"fa-brands fa-cc-mastercard text-2xl opacity-50\"></i>
          <i class=\"fa-brands fa-cc-paypal text-2xl opacity-50\"></i>
          <i class=\"fa-brands fa-cc-stripe text-2xl opacity-50\"></i>
        </div>
      </div>
    </div>
  </div>
</footer>

";
        // line 78
        yield ($context["cookie"] ?? null);
        yield "

<script src=\"";
        // line 80
        yield ($context["bootstrap"] ?? null);
        yield "\" type=\"text/javascript\"></script>
";
        // line 81
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["scripts"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["script"]) {
            // line 82
            yield "  <script src=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["script"], "href", [], "any", false, false, false, 82);
            yield "\" type=\"text/javascript\"></script>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['script'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 84
        yield "
<script>
// Mobile search toggle
document.getElementById('mobile-search-toggle')?.addEventListener('click', function() {
  document.getElementById('mobile-search')?.classList.toggle('hidden');
});
</script>

</body>
</html>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "catalog/view/template/common/footer.twig";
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
        return array (  246 => 84,  237 => 82,  233 => 81,  229 => 80,  224 => 78,  209 => 66,  194 => 56,  188 => 55,  182 => 54,  176 => 53,  171 => 51,  159 => 45,  151 => 43,  149 => 42,  143 => 41,  138 => 39,  126 => 33,  118 => 31,  116 => 30,  110 => 29,  104 => 28,  99 => 26,  94 => 23,  89 => 20,  78 => 18,  73 => 17,  65 => 15,  63 => 14,  58 => 12,  55 => 11,  53 => 10,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("</main>

<!-- Footer -->
<footer class=\"bg-gray-900 text-gray-400 mt-auto\">
  <!-- Main Footer -->
  <div class=\"container-shop py-12\">
    <div class=\"grid grid-cols-2 md:grid-cols-4 gap-8\">
      
      <!-- Information -->
      {% if informations or blog %}
      <div>
        <h3 class=\"text-white font-semibold mb-4\">{{ text_information }}</h3>
        <ul class=\"space-y-2.5\">
          {% if blog %}
            <li><a href=\"{{ blog }}\" class=\"hover:text-white transition-colors\">{{ text_blog }}</a></li>
          {% endif %}
          {% for information in informations %}
            <li><a href=\"{{ information.href }}\" class=\"hover:text-white transition-colors\">{{ information.title }}</a></li>
          {% endfor %}
        </ul>
      </div>
      {% endif %}

      <!-- Customer Service -->
      <div>
        <h3 class=\"text-white font-semibold mb-4\">{{ text_service }}</h3>
        <ul class=\"space-y-2.5\">
          <li><a href=\"{{ contact }}\" class=\"hover:text-white transition-colors\">{{ text_contact }}</a></li>
          <li><a href=\"{{ return }}\" class=\"hover:text-white transition-colors\">{{ text_return }}</a></li>
          {% if gdpr %}
            <li><a href=\"{{ gdpr }}\" class=\"hover:text-white transition-colors\">{{ text_gdpr }}</a></li>
          {% endif %}
          <li><a href=\"{{ sitemap }}\" class=\"hover:text-white transition-colors\">{{ text_sitemap }}</a></li>
        </ul>
      </div>

      <!-- Extras -->
      <div>
        <h3 class=\"text-white font-semibold mb-4\">{{ text_extra }}</h3>
        <ul class=\"space-y-2.5\">
          <li><a href=\"{{ manufacturer }}\" class=\"hover:text-white transition-colors\">{{ text_manufacturer }}</a></li>
          {% if affiliate %}
            <li><a href=\"{{ affiliate }}\" class=\"hover:text-white transition-colors\">{{ text_affiliate }}</a></li>
          {% endif %}
          <li><a href=\"{{ special }}\" class=\"hover:text-white transition-colors\">{{ text_special }}</a></li>
        </ul>
      </div>

      <!-- Account -->
      <div>
        <h3 class=\"text-white font-semibold mb-4\">{{ text_account }}</h3>
        <ul class=\"space-y-2.5\">
          <li><a href=\"{{ account }}\" class=\"hover:text-white transition-colors\">{{ text_account }}</a></li>
          <li><a href=\"{{ order }}\" class=\"hover:text-white transition-colors\">{{ text_order }}</a></li>
          <li><a href=\"{{ wishlist }}\" class=\"hover:text-white transition-colors\">{{ text_wishlist }}</a></li>
          <li><a href=\"{{ newsletter }}\" class=\"hover:text-white transition-colors\">{{ text_newsletter }}</a></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Bottom Footer -->
  <div class=\"border-t border-gray-800\">
    <div class=\"container-shop py-6\">
      <div class=\"flex flex-col md:flex-row items-center justify-between gap-4\">
        <p class=\"text-sm\">{{ powered }}</p>
        <div class=\"flex items-center gap-4\">
          <i class=\"fa-brands fa-cc-visa text-2xl opacity-50\"></i>
          <i class=\"fa-brands fa-cc-mastercard text-2xl opacity-50\"></i>
          <i class=\"fa-brands fa-cc-paypal text-2xl opacity-50\"></i>
          <i class=\"fa-brands fa-cc-stripe text-2xl opacity-50\"></i>
        </div>
      </div>
    </div>
  </div>
</footer>

{{ cookie }}

<script src=\"{{ bootstrap }}\" type=\"text/javascript\"></script>
{% for script in scripts %}
  <script src=\"{{ script.href }}\" type=\"text/javascript\"></script>
{% endfor %}

<script>
// Mobile search toggle
document.getElementById('mobile-search-toggle')?.addEventListener('click', function() {
  document.getElementById('mobile-search')?.classList.toggle('hidden');
});
</script>

</body>
</html>
", "catalog/view/template/common/footer.twig", "C:\\xampp\\htdocs\\shop\\catalog\\view\\template\\common\\footer.twig");
    }
}
