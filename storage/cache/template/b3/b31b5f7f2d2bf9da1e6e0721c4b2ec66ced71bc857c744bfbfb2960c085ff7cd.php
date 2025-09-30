<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* extension/payment/bkash.twig */
class __TwigTemplate_3fa20607149558c4f898d6e9176f1491f40d8d92f52b0410d4c525bfdf3a62a4 extends \Twig\Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 1
        echo ($context["header"] ?? null);
        echo ($context["column_left"] ?? null);
        echo "
<div id=\"content\">
  <div class=\"page-header\">
    <div class=\"container-fluid\">
      <div class=\"pull-right\">
        <button type=\"submit\" form=\"form-bkash\" data-toggle=\"tooltip\" title=\"";
        // line 6
        echo ($context["button_save"] ?? null);
        echo "\" class=\"btn btn-primary\"><i class=\"fa fa-save\"></i></button>
        <a href=\"";
        // line 7
        echo ($context["cancel"] ?? null);
        echo "\" data-toggle=\"tooltip\" title=\"";
        echo ($context["button_cancel"] ?? null);
        echo "\" class=\"btn btn-default\"><i class=\"fa fa-reply\"></i></a></div>
      <h1>";
        // line 8
        echo ($context["heading_title"] ?? null);
        echo "</h1>
      <ul class=\"breadcrumb\">
        ";
        // line 10
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["breadcrumbs"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["breadcrumb"]) {
            // line 11
            echo "        <li><a href=\"";
            echo twig_get_attribute($this->env, $this->source, $context["breadcrumb"], "href", [], "any", false, false, false, 11);
            echo "\">";
            echo twig_get_attribute($this->env, $this->source, $context["breadcrumb"], "text", [], "any", false, false, false, 11);
            echo "</a></li>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['breadcrumb'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 13
        echo "      </ul>
    </div>
  </div>
  <div class=\"container-fluid\">
   ";
        // line 17
        if (($context["error_warning"] ?? null)) {
            // line 18
            echo "    <div class=\"alert alert-danger\"><i class=\"fa fa-exclamation-circle\"></i> ";
            echo ($context["error_warning"] ?? null);
            echo "
      <button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times</button>
    </div>
     ";
        }
        // line 22
        echo "    <div class=\"panel panel-default\">
      <div class=\"panel-heading\">
        <h3 class=\"panel-title\"><i class=\"fa fa-pencil\"></i> ";
        // line 24
        echo ($context["text_edit"] ?? null);
        echo "</h3>
      </div>
      <div class=\"panel-body\">
        <form action=\"";
        // line 27
        echo ($context["action"] ?? null);
        echo "\" method=\"post\" enctype=\"multipart/form-data\" id=\"payment-form-bkash\" class=\"form-horizontal\">
          <div class=\"form-group\">
            <label class=\"col-sm-2 control-label\" for=\"app_key\"><span data-toggle=\"tooltip\" title=\"payment_app_key\">App Key</span></label>
            <div class=\"col-sm-10\">
              <input type=\"text\" name=\"payment_bkash_app_key\" value=\"";
        // line 31
        echo ($context["payment_app_key"] ?? null);
        echo "\" placeholder=\"app key\" id=\"payment_app_key\" class=\"form-control\" />
            </div>
          </div>
           <div class=\"form-group\">
            <label class=\"col-sm-2 control-label\" for=\"payment_app_secret\"><span data-toggle=\"tooltip\" title=\"app_secret\">App Secret</span></label>
            <div class=\"col-sm-10\">
              <input type=\"text\" name=\"payment_bkash_app_secret\" value=\"";
        // line 37
        echo ($context["payment_app_secret"] ?? null);
        echo "\" placeholder=\"App Secret\" id=\"app_secret\" class=\"form-control\" />
            </div>
          </div>
          <div class=\"form-group\">
            <label class=\"col-sm-2 control-label\" for=\"payment_username\"><span data-toggle=\"tooltip\" title=\"username\">User Name</span></label>
            <div class=\"col-sm-10\">
              <input type=\"text\" name=\"payment_bkash_username\" value=\"";
        // line 43
        echo ($context["payment_username"] ?? null);
        echo "\" placeholder=\"User Name\" id=\"payment_username\" class=\"form-control\" />
            </div>
          </div>
          <div class=\"form-group\">
            <label class=\"col-sm-2 control-label\" for=\"payment_password\"><span data-toggle=\"tooltip\" title=\"Password\">Password</span></label>
            <div class=\"col-sm-10\">
              <input type=\"text\" name=\"payment_bkash_password\" value=\"";
        // line 49
        echo ($context["payment_password"] ?? null);
        echo "\" placeholder=\"Password\" id=\"payment_password\" class=\"form-control\" />
            </div>
          </div>
            
            
            <div class=\"form-group\">
            <label class=\"col-sm-2 control-label\" for=\"payment_grantTokenUrl\"><span data-toggle=\"tooltip\" title=\"grantTokenUrl\">Grant Token Url</span></label>
            <div class=\"col-sm-10\">
              <input type=\"text\" name=\"payment_bkash_grantTokenUrl\" value=\"";
        // line 57
        echo ($context["payment_grantTokenUrl"] ?? null);
        echo "\" placeholder=\"Grant Token Url\" id=\"payment_grantTokenUrl\" class=\"form-control\" />
            </div>
          </div>
            
           <div class=\"form-group\">
            <label class=\"col-sm-2 control-label\" for=\"createCheckoutUrl\"><span data-toggle=\"tooltip\" title=\"createCheckoutUrl\">Create Checkout Url</span></label>
            <div class=\"col-sm-10\">
              <input type=\"text\" name=\"payment_bkash_createCheckoutUrl\" value=\"";
        // line 64
        echo ($context["payment_createCheckoutUrl"] ?? null);
        echo "\" placeholder=\"Create Checkout Url\" id=\"createCheckoutUrl\" class=\"form-control\" />
            </div>
          </div>
            
          <div class=\"form-group\">
            <label class=\"col-sm-2 control-label\" for=\"executeCheckoutUrl\"><span data-toggle=\"tooltip\" title=\"executeCheckoutUrl\">Execute Checkout Url</span></label>
            <div class=\"col-sm-10\">
              <input type=\"text\" name=\"payment_bkash_executeCheckoutUrl\" value=\"";
        // line 71
        echo ($context["payment_executeCheckoutUrl"] ?? null);
        echo "\" placeholder=\"Execute Checkout Url\" id=\"executeCheckoutUrl\" class=\"form-control\" />
            </div>
          </div>
            
          <div class=\"form-group\">
            <label class=\"col-sm-2 control-label\" for=\"bkashscripturl\"><span data-toggle=\"tooltip\" title=\"bkashscripturl\">Bkash Script Url</span></label>
            <div class=\"col-sm-10\">
              <input type=\"text\" name=\"payment_bkash_bkashscripturl\" value=\"";
        // line 78
        echo ($context["payment_bkashscripturl"] ?? null);
        echo "\" placeholder=\"Bkash Script Url\" id=\"bkashscripturl\" class=\"form-control\" />
            </div>
          </div>
            
          <div class=\"form-group\">
            <label class=\"col-sm-2 control-label\" for=\"input-total\"><span data-toggle=\"tooltip\" title=\"";
        // line 83
        echo ($context["help_total"] ?? null);
        echo "\">";
        echo ($context["entry_total"] ?? null);
        echo "</span></label>
            <div class=\"col-sm-10\">
                <input type=\"text\" name=\"payment_bkash_total\" value=\"";
        // line 85
        echo ($context["payment_total"] ?? null);
        echo "\" placeholder=\"";
        echo ($context["entry_total"] ?? null);
        echo "\" id=\"input-total\" class=\"form-control\" />
            </div>
          </div>
          <div class=\"form-group\">
            <label class=\"col-sm-2 control-label\" for=\"input-order-status\">";
        // line 89
        echo ($context["entry_order_status"] ?? null);
        echo "</label>
            <div class=\"col-sm-10\">
              <select name=\"bkash_order_status_id\" id=\"input-order-status\" class=\"form-control\">
                ";
        // line 92
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["order_statuses"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["order_status"]) {
            // line 93
            echo "                ";
            if ((twig_get_attribute($this->env, $this->source, $context["order_status"], "order_status_id", [], "any", false, false, false, 93) == ($context["bkash_order_status_id"] ?? null))) {
                // line 94
                echo "                <option value=\"";
                echo twig_get_attribute($this->env, $this->source, $context["order_status"], "order_status_id", [], "any", false, false, false, 94);
                echo "\" selected=\"selected\">";
                echo twig_get_attribute($this->env, $this->source, $context["order_status"], "name", [], "any", false, false, false, 94);
                echo "</option>
                ";
            } else {
                // line 96
                echo "                <option value=\"";
                echo twig_get_attribute($this->env, $this->source, $context["order_status"], "order_status_id", [], "any", false, false, false, 96);
                echo "\">";
                echo twig_get_attribute($this->env, $this->source, $context["order_status"], "name", [], "any", false, false, false, 96);
                echo "</option>
                ";
            }
            // line 98
            echo "                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['order_status'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 99
        echo "              </select>
            </div>
          </div>
          <div class=\"form-group\">
            <label class=\"col-sm-2 control-label\" for=\"input-geo-zone\">";
        // line 103
        echo ($context["entry_geo_zone"] ?? null);
        echo "</label>
            <div class=\"col-sm-10\">
              <select name=\"bkash_geo_zone_id\" id=\"input-geo-zone\" class=\"form-control\">
                <option value=\"0\">";
        // line 106
        echo ($context["text_all_zones"] ?? null);
        echo "</option>
                ";
        // line 107
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["geo_zones"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["geo_zone"]) {
            // line 108
            echo "                ";
            if ((twig_get_attribute($this->env, $this->source, $context["geo_zone"], "geo_zone_id", [], "any", false, false, false, 108) == ($context["bkash_geo_zone_id"] ?? null))) {
                // line 109
                echo "                <option value=\"";
                echo twig_get_attribute($this->env, $this->source, $context["geo_zone"], "geo_zone_id", [], "any", false, false, false, 109);
                echo "\" selected=\"selected\">";
                echo twig_get_attribute($this->env, $this->source, $context["geo_zone"], "name", [], "any", false, false, false, 109);
                echo "</option>
                ";
            } else {
                // line 111
                echo "                <option value=\"";
                echo twig_get_attribute($this->env, $this->source, $context["geo_zone"], "geo_zone_id", [], "any", false, false, false, 111);
                echo "\">";
                echo twig_get_attribute($this->env, $this->source, $context["geo_zone"], "name", [], "any", false, false, false, 111);
                echo "</option>
                ";
            }
            // line 113
            echo "                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['geo_zone'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 114
        echo "              </select>
            </div>
          </div>
          <div class=\"form-group\">
            <label class=\"col-sm-2 control-label\" for=\"input-status\">";
        // line 118
        echo ($context["entry_status"] ?? null);
        echo "</label>
            <div class=\"col-sm-10\">
              <select name=\"payment_bkash_status\" id=\"input-status\" class=\"form-control\">
                ";
        // line 121
        if (($context["payment_bkash_status"] ?? null)) {
            // line 122
            echo "                <option value=\"1\" selected=\"selected\">";
            echo ($context["text_enabled"] ?? null);
            echo "</option>
                <option value=\"0\">";
            // line 123
            echo ($context["text_disabled"] ?? null);
            echo "</option>
                ";
        } else {
            // line 125
            echo "                <option value=\"1\">";
            echo ($context["text_enabled"] ?? null);
            echo "</option>
                <option value=\"0\" selected=\"selected\">";
            // line 126
            echo ($context["text_disabled"] ?? null);
            echo "</option>
                ";
        }
        // line 128
        echo "              </select>
            </div>
          </div>
          <div class=\"form-group\">
            <label class=\"col-sm-2 control-label\" for=\"input-sort-order\">";
        // line 132
        echo ($context["entry_sort_order"] ?? null);
        echo "</label>
            <div class=\"col-sm-10\">
              <input type=\"text\" name=\"payment_bkash_sort_order\" value=\"";
        // line 134
        echo ($context["payment_bkash_sort_order"] ?? null);
        echo "\" placeholder=\"";
        echo ($context["entry_sort_order"] ?? null);
        echo "\" id=\"input-sort-order\" class=\"form-control\" />
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
";
        // line 142
        echo ($context["footer"] ?? null);
    }

    public function getTemplateName()
    {
        return "extension/payment/bkash.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  339 => 142,  326 => 134,  321 => 132,  315 => 128,  310 => 126,  305 => 125,  300 => 123,  295 => 122,  293 => 121,  287 => 118,  281 => 114,  275 => 113,  267 => 111,  259 => 109,  256 => 108,  252 => 107,  248 => 106,  242 => 103,  236 => 99,  230 => 98,  222 => 96,  214 => 94,  211 => 93,  207 => 92,  201 => 89,  192 => 85,  185 => 83,  177 => 78,  167 => 71,  157 => 64,  147 => 57,  136 => 49,  127 => 43,  118 => 37,  109 => 31,  102 => 27,  96 => 24,  92 => 22,  84 => 18,  82 => 17,  76 => 13,  65 => 11,  61 => 10,  56 => 8,  50 => 7,  46 => 6,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "extension/payment/bkash.twig", "");
    }
}
