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

/* cours/index.html.twig */
class __TwigTemplate_5534be0dff7cc33afc8a3e56cc86f082 extends Template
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

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "cours/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "cours/index.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Liste des cours";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 6
        yield "   <div class=\"d-flex justify-content-between align-items-center mb-3\">
        <h2>Liste des Cours</h2>
       <a href=\"";
        // line 8
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_cours_new");
        yield "\" class=\"btn btn-success\">
            + Nouveau Cours
        </a>
    </div>

<div class=\"row row-cols-1 row-cols-md-3 g-4\">

    ";
        // line 15
        $context["colors"] = ["bg-primary", "bg-success", "bg-info", "bg-warning", "bg-secondary"];
        // line 16
        yield "
    ";
        // line 17
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["cours"]) || array_key_exists("cours", $context) ? $context["cours"] : (function () { throw new RuntimeError('Variable "cours" does not exist.', 17, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["cour"]) {
            // line 18
            yield "        <div class=\"col\">
            <div class=\"card h-100 shadow-sm\">

                ";
            // line 22
            yield "                <div class=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["colors"]) || array_key_exists("colors", $context) ? $context["colors"] : (function () { throw new RuntimeError('Variable "colors" does not exist.', 22, $this->source); })()), (CoreExtension::getAttribute($this->env, $this->source, $context["cour"], "id", [], "any", false, false, false, 22) % Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["colors"]) || array_key_exists("colors", $context) ? $context["colors"] : (function () { throw new RuntimeError('Variable "colors" does not exist.', 22, $this->source); })()))), [], "array", false, false, false, 22), "html", null, true);
            yield "
                            text-white d-flex align-items-center justify-content-center\"
                     style=\"height: 140px;\">
                    <span class=\"fw-semibold text-center px-2\">
                         ";
            // line 26
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["cour"], "nom", [], "any", false, false, false, 26), "html", null, true);
            yield "
                    </span>
                </div>

                <div class=\"card-body\">
                    <h5 class=\"card-title\">";
            // line 31
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["cour"], "nom", [], "any", false, false, false, 31), "html", null, true);
            yield "</h5>

                    <p class=\"card-text text-muted mb-1\">
                        <strong>Semestre :</strong> ";
            // line 34
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["cour"], "semestre", [], "any", false, false, false, 34), "html", null, true);
            yield "
                    </p>

                    <p class=\"card-text\">
                        <strong>Formation :</strong>
                        ";
            // line 39
            yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["cour"], "formation", [], "any", false, false, false, 39)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cour"], "formation", [], "any", false, false, false, 39), "intitule", [], "any", false, false, false, 39), "html", null, true)) : ("Non assignée"));
            yield "
                    </p>

                    <p class=\"card-text small\">
                        ";
            // line 43
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["cour"], "description", [], "any", false, false, false, 43), 0, 100), "html", null, true);
            yield "
                        ";
            // line 44
            if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["cour"], "description", [], "any", false, false, false, 44)) > 100)) {
                yield "...";
            }
            // line 45
            yield "                    </p>
                </div>

                <div class=\"card-footer d-flex justify-content-between\">
                    <a href=\"";
            // line 49
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_cours_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["cour"], "id", [], "any", false, false, false, 49)]), "html", null, true);
            yield "\"
                       class=\"btn btn-sm btn-outline-primary\">
                        Voir
                    </a>

                    <a href=\"";
            // line 54
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_cours_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["cour"], "id", [], "any", false, false, false, 54)]), "html", null, true);
            yield "\"
                       class=\"btn btn-sm btn-outline-secondary\">
                        Modifier
                    </a>
                </div>

            </div>
        </div>
    ";
            $context['_iterated'] = true;
        }
        // line 62
        if (!$context['_iterated']) {
            // line 63
            yield "        <div class=\"col\">
            <div class=\"alert alert-warning\">
                Aucun cours trouvé.
            </div>
        </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['cour'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 69
        yield "
</div>

";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "cours/index.html.twig";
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
        return array (  214 => 69,  203 => 63,  201 => 62,  188 => 54,  180 => 49,  174 => 45,  170 => 44,  166 => 43,  159 => 39,  151 => 34,  145 => 31,  137 => 26,  129 => 22,  124 => 18,  119 => 17,  116 => 16,  114 => 15,  104 => 8,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Liste des cours{% endblock %}

{% block body %}
   <div class=\"d-flex justify-content-between align-items-center mb-3\">
        <h2>Liste des Cours</h2>
       <a href=\"{{ path('app_cours_new') }}\" class=\"btn btn-success\">
            + Nouveau Cours
        </a>
    </div>

<div class=\"row row-cols-1 row-cols-md-3 g-4\">

    {% set colors = ['bg-primary', 'bg-success', 'bg-info', 'bg-warning', 'bg-secondary'] %}

    {% for cour in cours %}
        <div class=\"col\">
            <div class=\"card h-100 shadow-sm\">

                {# Bloc couleur neutre #}
                <div class=\"{{ colors[cour.id % colors|length] }}
                            text-white d-flex align-items-center justify-content-center\"
                     style=\"height: 140px;\">
                    <span class=\"fw-semibold text-center px-2\">
                         {{ cour.nom }}
                    </span>
                </div>

                <div class=\"card-body\">
                    <h5 class=\"card-title\">{{ cour.nom }}</h5>

                    <p class=\"card-text text-muted mb-1\">
                        <strong>Semestre :</strong> {{ cour.semestre }}
                    </p>

                    <p class=\"card-text\">
                        <strong>Formation :</strong>
                        {{ cour.formation ? cour.formation.intitule : 'Non assignée' }}
                    </p>

                    <p class=\"card-text small\">
                        {{ cour.description|slice(0, 100) }}
                        {% if cour.description|length > 100 %}...{% endif %}
                    </p>
                </div>

                <div class=\"card-footer d-flex justify-content-between\">
                    <a href=\"{{ path('app_cours_show', {id: cour.id}) }}\"
                       class=\"btn btn-sm btn-outline-primary\">
                        Voir
                    </a>

                    <a href=\"{{ path('app_cours_edit', {id: cour.id}) }}\"
                       class=\"btn btn-sm btn-outline-secondary\">
                        Modifier
                    </a>
                </div>

            </div>
        </div>
    {% else %}
        <div class=\"col\">
            <div class=\"alert alert-warning\">
                Aucun cours trouvé.
            </div>
        </div>
    {% endfor %}

</div>

{% endblock %}
", "cours/index.html.twig", "/var/html/www/gestens/templates/cours/index.html.twig");
    }
}
