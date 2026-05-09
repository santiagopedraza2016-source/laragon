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

/* table/tracking/index.twig */
class __TwigTemplate_6c2cba810c56be918cac1427404a48ac extends Template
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
        yield ($context["active_message"] ?? null);
        yield "

<br>

";
        // line 5
        yield ($context["action_message"] ?? null);
        yield "

";
        // line 7
        yield ($context["delete_version"] ?? null);
        yield "

";
        // line 9
        yield ($context["create_version"] ?? null);
        yield "

";
        // line 11
        yield ($context["deactivate_tracking"] ?? null);
        yield "

";
        // line 13
        yield ($context["activate_tracking"] ?? null);
        yield "

";
        // line 15
        yield ($context["message"] ?? null);
        yield "

";
        // line 17
        yield ($context["sql_dump"] ?? null);
        yield "

";
        // line 19
        yield ($context["schema_snapshot"] ?? null);
        yield "

";
        // line 21
        yield ($context["tracking_report_rows"] ?? null);
        yield "

";
        // line 23
        yield ($context["tracking_report"] ?? null);
        yield "

";
        // line 25
        yield ($context["main"] ?? null);
        yield "

<br class=\"clearfloat\">
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "table/tracking/index.twig";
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
        return array (  99 => 25,  94 => 23,  89 => 21,  84 => 19,  79 => 17,  74 => 15,  69 => 13,  64 => 11,  59 => 9,  54 => 7,  49 => 5,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "table/tracking/index.twig", "/mnt/storage/phpmyadmin.git/release/phpMyAdmin-6.0+snapshot/resources/templates/table/tracking/index.twig");
    }
}
