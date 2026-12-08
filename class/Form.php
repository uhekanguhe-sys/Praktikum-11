<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "email"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }
        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table class="form-table">';
        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            echo '<tr><td><label>' . $this->e($field["label"]) . '</label></td><td>';
            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"></textarea>';
                    break;
                case "select":
                    echo '<select name="' . $name . '">';
                    foreach ($field["options"] as $v => $label) {
                        echo '<option value="' . $this->e($v) . '">' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                case "checkbox":
                    foreach ($field["options"] as $v => $label) {
                        $type = $field["type"];
                        $suffix = $type === "checkbox" ? "[]" : "";
                        echo '<label class="choice"><input type="' . $type . '" name="' . $name . $suffix .
                            '" value="' . $this->e($v) . '"> ' . $this->e($label) . '</label>';
                    }
                    break;
                default:
                    echo '<input type="' . $this->e($field["type"]) . '" name="' . $name . '">';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button class="btn" type="submit">' .
            $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
