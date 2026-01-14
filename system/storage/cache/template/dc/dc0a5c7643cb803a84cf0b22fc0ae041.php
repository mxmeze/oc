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

/* catalog/view/template/product/thumb.twig */
class __TwigTemplate_857902fcadb97b1e98f62ed0129e5c72 extends Template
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
        yield "<div class=\"product-thumb card-hover group h-full flex flex-col\">
  <!-- Product Image -->
  <div class=\"relative overflow-hidden bg-gray-100 aspect-square\">
    <a href=\"";
        // line 4
        yield ($context["href"] ?? null);
        yield "\" class=\"block\">
      <img src=\"";
        // line 5
        yield ($context["thumb"] ?? null);
        yield "\" alt=\"";
        yield ($context["name"] ?? null);
        yield "\" class=\"w-full h-full object-cover group-hover:scale-105 transition-transform duration-500\"/>
    </a>
    
    ";
        // line 8
        if (($context["special"] ?? null)) {
            // line 9
            yield "      <span class=\"absolute top-3 left-3 badge-danger\">Sale</span>
    ";
        }
        // line 11
        yield "    
    <!-- Quick Actions -->
    <div class=\"absolute inset-x-3 bottom-3 flex gap-2 opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition-all duration-300\">
      <form method=\"post\" data-oc-toggle=\"ajax\" data-oc-load=\"";
        // line 14
        yield ($context["cart"] ?? null);
        yield "\" data-oc-target=\"#cart\" class=\"flex-1 flex gap-2\">
        <button type=\"submit\" formaction=\"";
        // line 15
        yield ($context["cart_add"] ?? null);
        yield "\" class=\"flex-1 bg-white/95 backdrop-blur-sm text-gray-900 hover:bg-primary-600 hover:text-white font-medium py-2.5 px-4 rounded-xl transition-colors shadow-sm flex items-center justify-center gap-2\">
          <i class=\"fa-solid fa-shopping-bag\"></i>
          <span class=\"text-sm\">Add to Cart</span>
        </button>
        <button type=\"submit\" formaction=\"";
        // line 19
        yield ($context["wishlist_add"] ?? null);
        yield "\" class=\"bg-white/95 backdrop-blur-sm text-gray-600 hover:text-red-500 p-2.5 rounded-xl transition-colors shadow-sm\" title=\"";
        yield ($context["button_wishlist"] ?? null);
        yield "\">
          <i class=\"fa-solid fa-heart\"></i>
        </button>
        <input type=\"hidden\" name=\"product_id\" value=\"";
        // line 22
        yield ($context["product_id"] ?? null);
        yield "\"/>
        <input type=\"hidden\" name=\"quantity\" value=\"";
        // line 23
        yield ($context["minimum"] ?? null);
        yield "\"/>
      </form>
    </div>
  </div>
  
  <!-- Product Info -->
  <div class=\"p-4 flex flex-col flex-1\">
    <h3 class=\"font-medium text-gray-900 mb-1 line-clamp-2 group-hover:text-primary-600 transition-colors\">
      <a href=\"";
        // line 31
        yield ($context["href"] ?? null);
        yield "\">";
        yield ($context["name"] ?? null);
        yield "</a>
    </h3>
    
    ";
        // line 34
        if ((($context["review_status"] ?? null) && ($context["rating"] ?? null))) {
            // line 35
            yield "      <div class=\"flex items-center gap-1 mb-2\">
        ";
            // line 36
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(range(1, 5));
            foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                // line 37
                yield "          <i class=\"fa-";
                if ((($context["rating"] ?? null) >= $context["i"])) {
                    yield "solid";
                } else {
                    yield "regular";
                }
                yield " fa-star text-xs ";
                if ((($context["rating"] ?? null) >= $context["i"])) {
                    yield "text-amber-400";
                } else {
                    yield "text-gray-300";
                }
                yield "\"></i>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['i'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 39
            yield "      </div>
    ";
        }
        // line 41
        yield "    
    <div class=\"mt-auto pt-2\">
      ";
        // line 43
        if (($context["price"] ?? null)) {
            // line 44
            yield "        <div class=\"flex items-baseline gap-2\">
          ";
            // line 45
            if (($context["special"] ?? null)) {
                // line 46
                yield "            <span class=\"text-lg font-bold text-gray-900\">";
                yield ($context["special"] ?? null);
                yield "</span>
            <span class=\"text-sm text-gray-400 line-through\">";
                // line 47
                yield ($context["price"] ?? null);
                yield "</span>
          ";
            } else {
                // line 49
                yield "            <span class=\"text-lg font-bold text-gray-900\">";
                yield ($context["price"] ?? null);
                yield "</span>
          ";
            }
            // line 51
            yield "        </div>
        ";
            // line 52
            if (($context["tax"] ?? null)) {
                // line 53
                yield "          <p class=\"text-xs text-gray-500 mt-0.5\">";
                yield ($context["text_tax"] ?? null);
                yield " ";
                yield ($context["tax"] ?? null);
                yield "</p>
        ";
            }
            // line 55
            yield "      ";
        }
        // line 56
        yield "    </div>
  </div>
</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "catalog/view/template/product/thumb.twig";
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
        return array (  187 => 56,  184 => 55,  176 => 53,  174 => 52,  171 => 51,  165 => 49,  160 => 47,  155 => 46,  153 => 45,  150 => 44,  148 => 43,  144 => 41,  140 => 39,  121 => 37,  117 => 36,  114 => 35,  112 => 34,  104 => 31,  93 => 23,  89 => 22,  81 => 19,  74 => 15,  70 => 14,  65 => 11,  61 => 9,  59 => 8,  51 => 5,  47 => 4,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<div class=\"product-thumb card-hover group h-full flex flex-col\">
  <!-- Product Image -->
  <div class=\"relative overflow-hidden bg-gray-100 aspect-square\">
    <a href=\"{{ href }}\" class=\"block\">
      <img src=\"{{ thumb }}\" alt=\"{{ name }}\" class=\"w-full h-full object-cover group-hover:scale-105 transition-transform duration-500\"/>
    </a>
    
    {% if special %}
      <span class=\"absolute top-3 left-3 badge-danger\">Sale</span>
    {% endif %}
    
    <!-- Quick Actions -->
    <div class=\"absolute inset-x-3 bottom-3 flex gap-2 opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition-all duration-300\">
      <form method=\"post\" data-oc-toggle=\"ajax\" data-oc-load=\"{{ cart }}\" data-oc-target=\"#cart\" class=\"flex-1 flex gap-2\">
        <button type=\"submit\" formaction=\"{{ cart_add }}\" class=\"flex-1 bg-white/95 backdrop-blur-sm text-gray-900 hover:bg-primary-600 hover:text-white font-medium py-2.5 px-4 rounded-xl transition-colors shadow-sm flex items-center justify-center gap-2\">
          <i class=\"fa-solid fa-shopping-bag\"></i>
          <span class=\"text-sm\">Add to Cart</span>
        </button>
        <button type=\"submit\" formaction=\"{{ wishlist_add }}\" class=\"bg-white/95 backdrop-blur-sm text-gray-600 hover:text-red-500 p-2.5 rounded-xl transition-colors shadow-sm\" title=\"{{ button_wishlist }}\">
          <i class=\"fa-solid fa-heart\"></i>
        </button>
        <input type=\"hidden\" name=\"product_id\" value=\"{{ product_id }}\"/>
        <input type=\"hidden\" name=\"quantity\" value=\"{{ minimum }}\"/>
      </form>
    </div>
  </div>
  
  <!-- Product Info -->
  <div class=\"p-4 flex flex-col flex-1\">
    <h3 class=\"font-medium text-gray-900 mb-1 line-clamp-2 group-hover:text-primary-600 transition-colors\">
      <a href=\"{{ href }}\">{{ name }}</a>
    </h3>
    
    {% if review_status and rating %}
      <div class=\"flex items-center gap-1 mb-2\">
        {% for i in 1..5 %}
          <i class=\"fa-{% if rating >= i %}solid{% else %}regular{% endif %} fa-star text-xs {% if rating >= i %}text-amber-400{% else %}text-gray-300{% endif %}\"></i>
        {% endfor %}
      </div>
    {% endif %}
    
    <div class=\"mt-auto pt-2\">
      {% if price %}
        <div class=\"flex items-baseline gap-2\">
          {% if special %}
            <span class=\"text-lg font-bold text-gray-900\">{{ special }}</span>
            <span class=\"text-sm text-gray-400 line-through\">{{ price }}</span>
          {% else %}
            <span class=\"text-lg font-bold text-gray-900\">{{ price }}</span>
          {% endif %}
        </div>
        {% if tax %}
          <p class=\"text-xs text-gray-500 mt-0.5\">{{ text_tax }} {{ tax }}</p>
        {% endif %}
      {% endif %}
    </div>
  </div>
</div>
", "catalog/view/template/product/thumb.twig", "C:\\xampp\\htdocs\\shop\\catalog\\view\\template\\product\\thumb.twig");
    }
}
