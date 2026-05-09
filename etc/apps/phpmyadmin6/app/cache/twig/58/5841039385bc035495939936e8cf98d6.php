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

/* table/browse_foreigners/column_element.twig */
class __TwigTemplate_8fa593e3dfe71e18c0872ea6278c5ee0 extends Template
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
        yield "<td";
        yield (((($tmp = ($context["nowrap"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (" class=\"text-nowrap\"") : (""));
        yield ">
    ";
        // line 2
        yield (((($tmp = ($context["is_selected"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("<strong>") : (""));
        // line 3
        yield "<a class=\"foreign_value\" data-key=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["keyname"] ?? null), "html", null, true);
        yield "\" href=\"#\" title=\"";
        // line 4
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(\_gettext("Use this value"), "html", null, true);
        yield (((($tmp =  !Twig\Extension\CoreExtension::testEmpty(($context["title"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((": " . ($context["title"] ?? null)), "html", null, true)) : (""));
        yield "\">";
        // line 5
        if ((($tmp = ($context["nowrap"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 6
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["keyname"] ?? null), "html", null, true);
        } else {
            // line 8
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["description"] ?? null), "html", null, true);
        }
        // line 10
        yield "</a>";
        // line 11
        yield (((($tmp = ($context["is_selected"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("</strong>") : (""));
        yield "
</td>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "table/browse_foreigners/column_element.twig";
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
        return array (  67 => 11,  65 => 10,  62 => 8,  59 => 6,  57 => 5,  53 => 4,  49 => 3,  47 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "table/browse_foreigners/column_element.twig", "/mnt/storage/phpmyadmin.git/release/phpMyAdmin-6.0+snapshot/resources/templates/table/browse_foreigners/column_element.twig");
    }
}
