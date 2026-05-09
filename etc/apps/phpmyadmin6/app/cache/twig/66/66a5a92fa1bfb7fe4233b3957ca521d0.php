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

/* display/results/checkbox_and_links.twig */
class __TwigTemplate_afc67c835222cc0221ea7aee144ae612 extends Template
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
        if ((($context["position"] ?? null) == "left")) {
            // line 2
            yield "  ";
            if ((($tmp = ($context["has_checkbox"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 3
                yield "    <td class=\"text-center d-print-none\">
      <input type=\"checkbox\" class=\"multi_checkbox checkall\" id=\"id_rows_to_delete";
                // line 5
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["row_number"] ?? null), "html", null, true);
                yield "_left\" name=\"rows_to_delete[";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["row_number"] ?? null), "html", null, true);
                yield "]\" value=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["where_clause"] ?? null), "html", null, true);
                yield "\">
      <input type=\"hidden\" class=\"condition_array\" value=\"";
                // line 6
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["condition"] ?? null), "html", null, true);
                yield "\">
    </td>
  ";
            }
            // line 9
            yield "
  ";
            // line 10
            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, ($context["edit"] ?? null), "url", [], "any", false, false, false, 10))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 11
                yield "    <td class=\"text-center d-print-none edit_row_anchor";
                yield (((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, ($context["edit"] ?? null), "clause_is_unique", [], "any", false, false, false, 11)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (" nonunique") : (""));
                yield "\" data-grid-edit-config=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["grid_edit_config"] ?? null), "html", null, true);
                yield "\">
      <span class=\"text-nowrap\">
        ";
                // line 13
                if ((($context["grid_edit_config"] ?? null) == "disabled")) {
                    // line 14
                    yield "          ";
                    $context["grid_edit_tooltip"] = [];
                    // line 15
                    yield "        ";
                } elseif ((($context["grid_edit_config"] ?? null) == "click")) {
                    // line 16
                    yield "          ";
                    $context["grid_edit_tooltip"] = ["data-bs-toggle" => "tooltip", "data-bs-placement" => "right", "title" => \_gettext("You can also edit most values by clicking directly on them.")];
                    // line 17
                    yield "        ";
                } else {
                    // line 18
                    yield "          ";
                    $context["grid_edit_tooltip"] = ["data-bs-toggle" => "tooltip", "data-bs-placement" => "right", "title" => \_gettext("You can also edit most values by double-clicking directly on them.")];
                    // line 19
                    yield "        ";
                }
                // line 20
                yield "        ";
                yield PhpMyAdmin\Html\Generator::linkOrButton(CoreExtension::getAttribute($this->env, $this->source, ($context["edit"] ?? null), "url", [], "any", false, false, false, 20), CoreExtension::getAttribute($this->env, $this->source, ($context["edit"] ?? null), "params", [], "any", false, false, false, 20), CoreExtension::getAttribute($this->env, $this->source, ($context["edit"] ?? null), "string", [], "any", false, false, false, 20), ($context["grid_edit_tooltip"] ?? null));
                yield "
        ";
                // line 21
                if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(($context["where_clause"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 22
                    yield "          <input type=\"hidden\" class=\"where_clause\" value=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["where_clause"] ?? null), "html", null, true);
                    yield "\">
        ";
                }
                // line 24
                yield "      </span>
    </td>
  ";
            }
            // line 27
            yield "
  ";
            // line 28
            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, ($context["copy"] ?? null), "url", [], "any", false, false, false, 28))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 29
                yield "    <td class=\"text-center d-print-none\">
      <span class=\"text-nowrap\">
        ";
                // line 31
                yield PhpMyAdmin\Html\Generator::linkOrButton(CoreExtension::getAttribute($this->env, $this->source, ($context["copy"] ?? null), "url", [], "any", false, false, false, 31), CoreExtension::getAttribute($this->env, $this->source, ($context["copy"] ?? null), "params", [], "any", false, false, false, 31), CoreExtension::getAttribute($this->env, $this->source, ($context["copy"] ?? null), "string", [], "any", false, false, false, 31));
                yield "
        ";
                // line 32
                if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(($context["where_clause"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 33
                    yield "          <input type=\"hidden\" class=\"where_clause\" value=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["where_clause"] ?? null), "html", null, true);
                    yield "\">
        ";
                }
                // line 35
                yield "      </span>
    </td>
  ";
            }
            // line 38
            yield "
  ";
            // line 39
            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, ($context["delete"] ?? null), "url", [], "any", false, false, false, 39))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 40
                yield "    <td class=\"text-center d-print-none";
                yield (((($tmp = ($context["is_ajax"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (" ajax") : (""));
                yield "\">
      <span class=\"text-nowrap\">
        ";
                // line 42
                yield PhpMyAdmin\Html\Generator::linkOrButton(CoreExtension::getAttribute($this->env, $this->source, ($context["delete"] ?? null), "url", [], "any", false, false, false, 42), CoreExtension::getAttribute($this->env, $this->source, ($context["delete"] ?? null), "params", [], "any", false, false, false, 42), CoreExtension::getAttribute($this->env, $this->source, ($context["delete"] ?? null), "string", [], "any", false, false, false, 42), ["class" => "delete_row requireConfirm ajax"]);
                yield "
        ";
                // line 43
                if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(($context["js_conf"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 44
                    yield "          <div class=\"hide\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["js_conf"] ?? null), "html", null, true);
                    yield "</div>
        ";
                }
                // line 46
                yield "      </span>
    </td>
  ";
            }
        } elseif ((        // line 49
($context["position"] ?? null) == "right")) {
            // line 50
            yield "  ";
            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, ($context["delete"] ?? null), "url", [], "any", false, false, false, 50))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 51
                yield "    <td class=\"text-center d-print-none";
                yield (((($tmp = ($context["is_ajax"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (" ajax") : (""));
                yield "\">
      <span class=\"text-nowrap\">
        ";
                // line 53
                yield PhpMyAdmin\Html\Generator::linkOrButton(CoreExtension::getAttribute($this->env, $this->source, ($context["delete"] ?? null), "url", [], "any", false, false, false, 53), CoreExtension::getAttribute($this->env, $this->source, ($context["delete"] ?? null), "params", [], "any", false, false, false, 53), CoreExtension::getAttribute($this->env, $this->source, ($context["delete"] ?? null), "string", [], "any", false, false, false, 53), ["class" => "delete_row requireConfirm ajax"]);
                yield "
        ";
                // line 54
                if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(($context["js_conf"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 55
                    yield "          <div class=\"hide\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["js_conf"] ?? null), "html", null, true);
                    yield "</div>
        ";
                }
                // line 57
                yield "      </span>
    </td>
  ";
            }
            // line 60
            yield "
  ";
            // line 61
            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, ($context["copy"] ?? null), "url", [], "any", false, false, false, 61))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 62
                yield "    <td class=\"text-center d-print-none\">
      <span class=\"text-nowrap\">
        ";
                // line 64
                yield PhpMyAdmin\Html\Generator::linkOrButton(CoreExtension::getAttribute($this->env, $this->source, ($context["copy"] ?? null), "url", [], "any", false, false, false, 64), CoreExtension::getAttribute($this->env, $this->source, ($context["copy"] ?? null), "params", [], "any", false, false, false, 64), CoreExtension::getAttribute($this->env, $this->source, ($context["copy"] ?? null), "string", [], "any", false, false, false, 64));
                yield "
        ";
                // line 65
                if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(($context["where_clause"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 66
                    yield "          <input type=\"hidden\" class=\"where_clause\" value=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["where_clause"] ?? null), "html", null, true);
                    yield "\">
        ";
                }
                // line 68
                yield "      </span>
    </td>
  ";
            }
            // line 71
            yield "
  ";
            // line 72
            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, ($context["edit"] ?? null), "url", [], "any", false, false, false, 72))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 73
                yield "    <td class=\"text-center d-print-none edit_row_anchor";
                yield (((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, ($context["edit"] ?? null), "clause_is_unique", [], "any", false, false, false, 73)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (" nonunique") : (""));
                yield "\" data-grid-edit-config=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["grid_edit_config"] ?? null), "html", null, true);
                yield "\">
      <span class=\"text-nowrap\">
        ";
                // line 75
                if ((($context["grid_edit_config"] ?? null) == "disabled")) {
                    // line 76
                    yield "          ";
                    $context["grid_edit_tooltip"] = [];
                    // line 77
                    yield "        ";
                } elseif ((($context["grid_edit_config"] ?? null) == "click")) {
                    // line 78
                    yield "          ";
                    $context["grid_edit_tooltip"] = ["data-bs-toggle" => "tooltip", "data-bs-placement" => "left", "title" => \_gettext("You can also edit most values by clicking directly on them.")];
                    // line 79
                    yield "        ";
                } else {
                    // line 80
                    yield "          ";
                    $context["grid_edit_tooltip"] = ["data-bs-toggle" => "tooltip", "data-bs-placement" => "left", "title" => \_gettext("You can also edit most values by double-clicking directly on them.")];
                    // line 81
                    yield "        ";
                }
                // line 82
                yield "        ";
                yield PhpMyAdmin\Html\Generator::linkOrButton(CoreExtension::getAttribute($this->env, $this->source, ($context["edit"] ?? null), "url", [], "any", false, false, false, 82), CoreExtension::getAttribute($this->env, $this->source, ($context["edit"] ?? null), "params", [], "any", false, false, false, 82), CoreExtension::getAttribute($this->env, $this->source, ($context["edit"] ?? null), "string", [], "any", false, false, false, 82), ($context["grid_edit_tooltip"] ?? null));
                yield "
        ";
                // line 83
                if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(($context["where_clause"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 84
                    yield "          <input type=\"hidden\" class=\"where_clause\" value=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["where_clause"] ?? null), "html", null, true);
                    yield "\">
        ";
                }
                // line 86
                yield "      </span>
    </td>
  ";
            }
            // line 89
            yield "
  ";
            // line 90
            if ((($tmp = ($context["has_checkbox"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 91
                yield "    <td class=\"text-center d-print-none\">
      <input type=\"checkbox\" class=\"multi_checkbox checkall\" id=\"id_rows_to_delete";
                // line 93
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["row_number"] ?? null), "html", null, true);
                yield "_right\" name=\"rows_to_delete[";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["row_number"] ?? null), "html", null, true);
                yield "]\" value=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["where_clause"] ?? null), "html", null, true);
                yield "\">
      <input type=\"hidden\" class=\"condition_array\" value=\"";
                // line 94
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["condition"] ?? null), "html", null, true);
                yield "\">
    </td>
  ";
            }
        } else {
            // line 98
            yield "  ";
            if ((($tmp = ($context["has_checkbox"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 99
                yield "    <td class=\"text-center d-print-none\">
      <input type=\"checkbox\" class=\"multi_checkbox checkall\" id=\"id_rows_to_delete";
                // line 101
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["row_number"] ?? null), "html", null, true);
                yield "_left\" name=\"rows_to_delete[";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["row_number"] ?? null), "html", null, true);
                yield "]\" value=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["where_clause"] ?? null), "html", null, true);
                yield "\">
      <input type=\"hidden\" class=\"condition_array\" value=\"";
                // line 102
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["condition"] ?? null), "html", null, true);
                yield "\">
    </td>
  ";
            }
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "display/results/checkbox_and_links.twig";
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
        return array (  311 => 102,  303 => 101,  300 => 99,  297 => 98,  290 => 94,  282 => 93,  279 => 91,  277 => 90,  274 => 89,  269 => 86,  263 => 84,  261 => 83,  256 => 82,  253 => 81,  250 => 80,  247 => 79,  244 => 78,  241 => 77,  238 => 76,  236 => 75,  228 => 73,  226 => 72,  223 => 71,  218 => 68,  212 => 66,  210 => 65,  206 => 64,  202 => 62,  200 => 61,  197 => 60,  192 => 57,  186 => 55,  184 => 54,  180 => 53,  174 => 51,  171 => 50,  169 => 49,  164 => 46,  158 => 44,  156 => 43,  152 => 42,  146 => 40,  144 => 39,  141 => 38,  136 => 35,  130 => 33,  128 => 32,  124 => 31,  120 => 29,  118 => 28,  115 => 27,  110 => 24,  104 => 22,  102 => 21,  97 => 20,  94 => 19,  91 => 18,  88 => 17,  85 => 16,  82 => 15,  79 => 14,  77 => 13,  69 => 11,  67 => 10,  64 => 9,  58 => 6,  50 => 5,  47 => 3,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "display/results/checkbox_and_links.twig", "C:\\laragon\\etc\\apps\\phpmyadmin6\\resources\\templates\\display\\results\\checkbox_and_links.twig");
    }
}
