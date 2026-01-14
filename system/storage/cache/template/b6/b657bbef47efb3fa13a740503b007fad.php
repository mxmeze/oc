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

/* catalog/view/template/common/cart.twig */
class __TwigTemplate_ffb0c88b6ae76fad9c3696deea37ef7f extends Template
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
  <button type=\"button\" data-bs-toggle=\"dropdown\" class=\"btn-icon relative\" aria-expanded=\"false\">
    <i class=\"fa-solid fa-shopping-bag\"></i>
    ";
        // line 4
        if (($context["products"] ?? null)) {
            // line 5
            yield "      <span class=\"absolute -top-1 -right-1 w-5 h-5 bg-primary-600 text-white text-xs font-bold rounded-full flex items-center justify-center\">
        ";
            // line 6
            yield Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["products"] ?? null));
            yield "
      </span>
    ";
        }
        // line 9
        yield "  </button>
  
  <div class=\"dropdown-menu dropdown-menu-end bg-white rounded-2xl shadow-lg border border-gray-100 p-0 min-w-[380px] mt-2 overflow-hidden\">
    ";
        // line 12
        if (($context["products"] ?? null)) {
            // line 13
            yield "      <!-- Cart Items -->
      <div class=\"max-h-80 overflow-y-auto scrollbar-thin p-4 space-y-4\">
        ";
            // line 15
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["products"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
                // line 16
                yield "          <div class=\"flex gap-3 animate-fade-in\">
            <!-- Product Image -->
            <div class=\"flex-shrink-0\">
              ";
                // line 19
                if (CoreExtension::getAttribute($this->env, $this->source, $context["product"], "thumb", [], "any", false, false, false, 19)) {
                    // line 20
                    yield "                <a href=\"";
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["product"], "href", [], "any", false, false, false, 20);
                    yield "\">
                  <img src=\"";
                    // line 21
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["product"], "thumb", [], "any", false, false, false, 21);
                    yield "\" alt=\"";
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["product"], "name", [], "any", false, false, false, 21);
                    yield "\" class=\"w-16 h-16 object-cover rounded-xl\"/>
                </a>
              ";
                }
                // line 24
                yield "            </div>
            
            <!-- Product Details -->
            <div class=\"flex-1 min-w-0\">
              <a href=\"";
                // line 28
                yield CoreExtension::getAttribute($this->env, $this->source, $context["product"], "href", [], "any", false, false, false, 28);
                yield "\" class=\"font-medium text-gray-900 hover:text-primary-600 transition-colors line-clamp-1\">
                ";
                // line 29
                yield CoreExtension::getAttribute($this->env, $this->source, $context["product"], "name", [], "any", false, false, false, 29);
                yield "
              </a>
              <div class=\"text-sm text-gray-500 mt-0.5\">
                ";
                // line 32
                yield CoreExtension::getAttribute($this->env, $this->source, $context["product"], "quantity", [], "any", false, false, false, 32);
                yield " × ";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["product"], "price", [], "any", false, false, false, 32);
                yield "
              </div>
              ";
                // line 34
                if (CoreExtension::getAttribute($this->env, $this->source, $context["product"], "option", [], "any", false, false, false, 34)) {
                    // line 35
                    yield "                <div class=\"text-xs text-gray-400 mt-1\">
                  ";
                    // line 36
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "option", [], "any", false, false, false, 36));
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
                    foreach ($context['_seq'] as $context["_key"] => $context["option"]) {
                        // line 37
                        yield "                    <span>";
                        yield CoreExtension::getAttribute($this->env, $this->source, $context["option"], "name", [], "any", false, false, false, 37);
                        yield ": ";
                        yield CoreExtension::getAttribute($this->env, $this->source, $context["option"], "value", [], "any", false, false, false, 37);
                        yield "</span>";
                        if ( !CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 37)) {
                            yield ", ";
                        }
                        // line 38
                        yield "                  ";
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
                    unset($context['_seq'], $context['_key'], $context['option'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 39
                    yield "                </div>
              ";
                }
                // line 41
                yield "            </div>
            
            <!-- Price & Remove -->
            <div class=\"flex flex-col items-end gap-1\">
              <span class=\"font-semibold text-gray-900\">";
                // line 45
                yield CoreExtension::getAttribute($this->env, $this->source, $context["product"], "total", [], "any", false, false, false, 45);
                yield "</span>
              <form action=\"";
                // line 46
                yield ($context["remove"] ?? null);
                yield "\" method=\"post\" data-oc-toggle=\"ajax\" data-oc-load=\"";
                yield ($context["list"] ?? null);
                yield "\" data-oc-target=\"#cart\">
                <input type=\"hidden\" name=\"key\" value=\"";
                // line 47
                yield CoreExtension::getAttribute($this->env, $this->source, $context["product"], "cart_id", [], "any", false, false, false, 47);
                yield "\">
                <button type=\"submit\" class=\"text-gray-400 hover:text-red-500 transition-colors p-1\" title=\"";
                // line 48
                yield ($context["button_remove"] ?? null);
                yield "\">
                  <i class=\"fa-solid fa-xmark\"></i>
                </button>
              </form>
            </div>
          </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['product'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 55
            yield "      </div>
      
      <!-- Cart Totals -->
      <div class=\"bg-gray-50 p-4 border-t border-gray-100\">
        <div class=\"space-y-1.5 mb-4\">
          ";
            // line 60
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["totals"] ?? null));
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
            foreach ($context['_seq'] as $context["_key"] => $context["total"]) {
                // line 61
                yield "            <div class=\"flex justify-between text-sm ";
                if (CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 61)) {
                    yield "text-base font-semibold text-gray-900";
                } else {
                    yield "text-gray-600";
                }
                yield "\">
              <span>";
                // line 62
                yield CoreExtension::getAttribute($this->env, $this->source, $context["total"], "title", [], "any", false, false, false, 62);
                yield "</span>
              <span>";
                // line 63
                yield CoreExtension::getAttribute($this->env, $this->source, $context["total"], "text", [], "any", false, false, false, 63);
                yield "</span>
            </div>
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
            unset($context['_seq'], $context['_key'], $context['total'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 66
            yield "        </div>
        
        <!-- Cart Actions -->
        <div class=\"grid grid-cols-2 gap-2\">
          <a href=\"";
            // line 70
            yield ($context["cart"] ?? null);
            yield "\" class=\"btn-secondary text-center\">
            ";
            // line 71
            yield ($context["text_cart"] ?? null);
            yield "
          </a>
          <a href=\"";
            // line 73
            yield ($context["checkout"] ?? null);
            yield "\" class=\"btn-primary text-center\">
            ";
            // line 74
            yield ($context["text_checkout"] ?? null);
            yield "
          </a>
        </div>
      </div>
    ";
        } else {
            // line 79
            yield "      <!-- Empty Cart -->
      <div class=\"p-8 text-center\">
        <div class=\"w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4\">
          <i class=\"fa-solid fa-shopping-bag text-2xl text-gray-400\"></i>
        </div>
        <p class=\"text-gray-500\">";
            // line 84
            yield ($context["text_no_results"] ?? null);
            yield "</p>
      </div>
    ";
        }
        // line 87
        yield "  </div>
</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "catalog/view/template/common/cart.twig";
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
        return array (  292 => 87,  286 => 84,  279 => 79,  271 => 74,  267 => 73,  262 => 71,  258 => 70,  252 => 66,  235 => 63,  231 => 62,  222 => 61,  205 => 60,  198 => 55,  185 => 48,  181 => 47,  175 => 46,  171 => 45,  165 => 41,  161 => 39,  147 => 38,  138 => 37,  121 => 36,  118 => 35,  116 => 34,  109 => 32,  103 => 29,  99 => 28,  93 => 24,  85 => 21,  80 => 20,  78 => 19,  73 => 16,  69 => 15,  65 => 13,  63 => 12,  58 => 9,  52 => 6,  49 => 5,  47 => 4,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<div class=\"dropdown\">
  <button type=\"button\" data-bs-toggle=\"dropdown\" class=\"btn-icon relative\" aria-expanded=\"false\">
    <i class=\"fa-solid fa-shopping-bag\"></i>
    {% if products %}
      <span class=\"absolute -top-1 -right-1 w-5 h-5 bg-primary-600 text-white text-xs font-bold rounded-full flex items-center justify-center\">
        {{ products|length }}
      </span>
    {% endif %}
  </button>
  
  <div class=\"dropdown-menu dropdown-menu-end bg-white rounded-2xl shadow-lg border border-gray-100 p-0 min-w-[380px] mt-2 overflow-hidden\">
    {% if products %}
      <!-- Cart Items -->
      <div class=\"max-h-80 overflow-y-auto scrollbar-thin p-4 space-y-4\">
        {% for product in products %}
          <div class=\"flex gap-3 animate-fade-in\">
            <!-- Product Image -->
            <div class=\"flex-shrink-0\">
              {% if product.thumb %}
                <a href=\"{{ product.href }}\">
                  <img src=\"{{ product.thumb }}\" alt=\"{{ product.name }}\" class=\"w-16 h-16 object-cover rounded-xl\"/>
                </a>
              {% endif %}
            </div>
            
            <!-- Product Details -->
            <div class=\"flex-1 min-w-0\">
              <a href=\"{{ product.href }}\" class=\"font-medium text-gray-900 hover:text-primary-600 transition-colors line-clamp-1\">
                {{ product.name }}
              </a>
              <div class=\"text-sm text-gray-500 mt-0.5\">
                {{ product.quantity }} × {{ product.price }}
              </div>
              {% if product.option %}
                <div class=\"text-xs text-gray-400 mt-1\">
                  {% for option in product.option %}
                    <span>{{ option.name }}: {{ option.value }}</span>{% if not loop.last %}, {% endif %}
                  {% endfor %}
                </div>
              {% endif %}
            </div>
            
            <!-- Price & Remove -->
            <div class=\"flex flex-col items-end gap-1\">
              <span class=\"font-semibold text-gray-900\">{{ product.total }}</span>
              <form action=\"{{ remove }}\" method=\"post\" data-oc-toggle=\"ajax\" data-oc-load=\"{{ list }}\" data-oc-target=\"#cart\">
                <input type=\"hidden\" name=\"key\" value=\"{{ product.cart_id }}\">
                <button type=\"submit\" class=\"text-gray-400 hover:text-red-500 transition-colors p-1\" title=\"{{ button_remove }}\">
                  <i class=\"fa-solid fa-xmark\"></i>
                </button>
              </form>
            </div>
          </div>
        {% endfor %}
      </div>
      
      <!-- Cart Totals -->
      <div class=\"bg-gray-50 p-4 border-t border-gray-100\">
        <div class=\"space-y-1.5 mb-4\">
          {% for total in totals %}
            <div class=\"flex justify-between text-sm {% if loop.last %}text-base font-semibold text-gray-900{% else %}text-gray-600{% endif %}\">
              <span>{{ total.title }}</span>
              <span>{{ total.text }}</span>
            </div>
          {% endfor %}
        </div>
        
        <!-- Cart Actions -->
        <div class=\"grid grid-cols-2 gap-2\">
          <a href=\"{{ cart }}\" class=\"btn-secondary text-center\">
            {{ text_cart }}
          </a>
          <a href=\"{{ checkout }}\" class=\"btn-primary text-center\">
            {{ text_checkout }}
          </a>
        </div>
      </div>
    {% else %}
      <!-- Empty Cart -->
      <div class=\"p-8 text-center\">
        <div class=\"w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4\">
          <i class=\"fa-solid fa-shopping-bag text-2xl text-gray-400\"></i>
        </div>
        <p class=\"text-gray-500\">{{ text_no_results }}</p>
      </div>
    {% endif %}
  </div>
</div>
", "catalog/view/template/common/cart.twig", "C:\\xampp\\htdocs\\shop\\catalog\\view\\template\\common\\cart.twig");
    }
}
