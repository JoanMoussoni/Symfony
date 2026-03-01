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

/* base.html.twig */
class __TwigTemplate_52435b9beb8d2cd1ed2e3b412d1925a5 extends Template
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
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <title>Gestion des Cours </title>

    <!-- Bootstrap CSS -->
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css\" rel=\"stylesheet\">


    <!-- Bootstrap JS -->
    <script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js\"></script>

    <!--  Bootstrap icons -->
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css\" rel=\"stylesheet\">

</head>


<body>

<nav class=\"navbar navbar-expand-lg navbar-dark bg-dark\">
    <div class=\"container-fluid\">

        <a class=\"navbar-brand\" href=\"";
        // line 25
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_cours_index");
        yield "\">
            GestEns
        </a>

        <button class=\"navbar-toggler\"
                type=\"button\"
                data-bs-toggle=\"collapse\"
                data-bs-target=\"#navbarSupportedContent\"
                aria-controls=\"navbarSupportedContent\"
                aria-expanded=\"false\"
                aria-label=\"Toggle navigation\">
            <span class=\"navbar-toggler-icon\"></span>
        </button>

        <div class=\"collapse navbar-collapse\" id=\"navbarSupportedContent\">
            <ul class=\"navbar-nav me-auto mb-2 mb-lg-0\">

                 <li class=\"nav-item\">
                     <a class=\"nav-link active\" aria-current=\"page\" href=\"#\">Home</a>
                </li>

                <!-- FORMATIONS -->
                <li class=\"nav-item dropdown\">
                    <a class=\"nav-link dropdown-toggle\"
                       href=\"#\"
                       role=\"button\"
                       data-bs-toggle=\"dropdown\"
                       aria-expanded=\"false\">
                        Formations
                    </a>
                    <ul class=\"dropdown-menu\">
                        <li>
                            <a class=\"dropdown-item\" href=\"";
        // line 57
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_formations_index");
        yield "\">
                                 Liste des formations
                            </a>
                        </li>
                        <li>
                            <a class=\"dropdown-item\" href=\"";
        // line 62
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_formations_new");
        yield "\">
                                 Ajouter une formation
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- COURS -->
                <li class=\"nav-item dropdown\">
                    <a class=\"nav-link dropdown-toggle\"
                       href=\"#\"
                       role=\"button\"
                       data-bs-toggle=\"dropdown\"
                       aria-expanded=\"false\">
                        Cours
                    </a>
                    <ul class=\"dropdown-menu\">
                        <li>
                            <a class=\"dropdown-item\" href=\"";
        // line 80
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_cours_index");
        yield "\">
                                 Liste des cours
                            </a>
                        </li>
                        <li>
                            <a class=\"dropdown-item\" href=\"";
        // line 85
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_cours_new");
        yield "\">
                                 Ajouter un cours
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>

            <form class=\"d-flex\" role=\"search\">
              <input class=\"form-control me-2\" type=\"search\" placeholder=\"Search\" aria-label=\"Search\"/>
              <button class=\"btn btn-outline-success\" type=\"submit\">Search</button>
            </form>
        </div>
    </div>
</nav>

<div class=\"container mt-4\">
    ";
        // line 103
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 104
        yield "</div>

</body>
</html>
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 103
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

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "base.html.twig";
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
        return array (  185 => 103,  170 => 104,  168 => 103,  147 => 85,  139 => 80,  118 => 62,  110 => 57,  75 => 25,  49 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <title>Gestion des Cours </title>

    <!-- Bootstrap CSS -->
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css\" rel=\"stylesheet\">


    <!-- Bootstrap JS -->
    <script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js\"></script>

    <!--  Bootstrap icons -->
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css\" rel=\"stylesheet\">

</head>


<body>

<nav class=\"navbar navbar-expand-lg navbar-dark bg-dark\">
    <div class=\"container-fluid\">

        <a class=\"navbar-brand\" href=\"{{ path('app_cours_index') }}\">
            GestEns
        </a>

        <button class=\"navbar-toggler\"
                type=\"button\"
                data-bs-toggle=\"collapse\"
                data-bs-target=\"#navbarSupportedContent\"
                aria-controls=\"navbarSupportedContent\"
                aria-expanded=\"false\"
                aria-label=\"Toggle navigation\">
            <span class=\"navbar-toggler-icon\"></span>
        </button>

        <div class=\"collapse navbar-collapse\" id=\"navbarSupportedContent\">
            <ul class=\"navbar-nav me-auto mb-2 mb-lg-0\">

                 <li class=\"nav-item\">
                     <a class=\"nav-link active\" aria-current=\"page\" href=\"#\">Home</a>
                </li>

                <!-- FORMATIONS -->
                <li class=\"nav-item dropdown\">
                    <a class=\"nav-link dropdown-toggle\"
                       href=\"#\"
                       role=\"button\"
                       data-bs-toggle=\"dropdown\"
                       aria-expanded=\"false\">
                        Formations
                    </a>
                    <ul class=\"dropdown-menu\">
                        <li>
                            <a class=\"dropdown-item\" href=\"{{ path('app_formations_index') }}\">
                                 Liste des formations
                            </a>
                        </li>
                        <li>
                            <a class=\"dropdown-item\" href=\"{{ path('app_formations_new') }}\">
                                 Ajouter une formation
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- COURS -->
                <li class=\"nav-item dropdown\">
                    <a class=\"nav-link dropdown-toggle\"
                       href=\"#\"
                       role=\"button\"
                       data-bs-toggle=\"dropdown\"
                       aria-expanded=\"false\">
                        Cours
                    </a>
                    <ul class=\"dropdown-menu\">
                        <li>
                            <a class=\"dropdown-item\" href=\"{{ path('app_cours_index') }}\">
                                 Liste des cours
                            </a>
                        </li>
                        <li>
                            <a class=\"dropdown-item\" href=\"{{ path('app_cours_new') }}\">
                                 Ajouter un cours
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>

            <form class=\"d-flex\" role=\"search\">
              <input class=\"form-control me-2\" type=\"search\" placeholder=\"Search\" aria-label=\"Search\"/>
              <button class=\"btn btn-outline-success\" type=\"submit\">Search</button>
            </form>
        </div>
    </div>
</nav>

<div class=\"container mt-4\">
    {% block body %}{% endblock %}
</div>

</body>
</html>
", "base.html.twig", "/var/html/www/gestens/templates/base.html.twig");
    }
}
