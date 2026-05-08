<?php

declare(strict_types=1);

namespace Clesson\Silverstripe\Hints\Forms;

use Clesson\Silverstripe\Hints\Constants\HintType;
use SilverStripe\Forms\FormField;
use SilverStripe\ORM\FieldType\DBHTMLText;
use SilverStripe\View\Requirements;

/**
 * A read-only CMS form field that renders a collapsible alert panel.
 *
 * The field does not participate in form submission. It is used purely
 * as a UI hint to inform or warn the CMS editor.
 *
 * Usage example:
 *   HintField::create('MyHint', 'Important note', '<p>Please read this carefully.</p>')
 *       ->setType(HintType::WARNING)
 *       ->setCollapsed(true);
 *
 * @package Clesson\Silverstripe\Hints
 * @subpackage Forms
 */
class HintField extends FormField
{
    /**
     * The HTML content displayed inside the collapsible body.
     */
    protected string $content = '';

    /**
     * The alert type. One of the HintType constants.
     * Determines the visual style (colour) of the alert.
     */
    protected string $type = HintType::INFO;

    /**
     * Whether the alert is initially collapsed.
     * When true the body is hidden until the user clicks the heading.
     */
    protected bool $collapsed = false;

    /**
     * @param string $name    Field name (required by FormField, not stored).
     * @param string $title   The heading shown in the alert header.
     * @param string $content HTML content shown in the collapsible body.
     * @param mixed  $value   Unused — HintField stores no form value.
     */
    public function __construct(
        string $name,
        string $title = '',
        string $content = '',
        mixed $value = null,
    ) {
        $this->content = $content;

        parent::__construct($name, $title, $value);
    }

    /**
     * Sets the HTML content displayed in the collapsible body.
     *
     * @param string $content
     * @return static
     */
    public function setContent(string $content): static
    {
        $this->content = $content;

        return $this;
    }

    /**
     * Returns the HTML content as a DBHTMLText instance for safe template rendering.
     *
     * @return DBHTMLText
     */
    public function getContent(): DBHTMLText
    {
        /** @var DBHTMLText $field */
        $field = DBHTMLText::create('Content');
        $field->setValue($this->content);

        return $field;
    }

    /**
     * Sets the alert type. Use one of the HintType constants.
     *
     * @param string $type
     * @return static
     */
    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    /**
     * Returns the alert type string (e.g. 'info', 'warning').
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * Sets whether the alert is initially collapsed.
     *
     * @param bool $collapsed
     * @return static
     */
    public function setCollapsed(bool $collapsed): static
    {
        $this->collapsed = $collapsed;

        return $this;
    }

    /**
     * Returns whether the alert is initially collapsed.
     *
     * @return bool
     */
    public function isCollapsed(): bool
    {
        return $this->collapsed;
    }

    /**
     * Returns the CSS modifier class for the current alert type.
     *
     * @return string
     */
    public function getTypeClass(): string
    {
        return 'hint-field--' . $this->type;
    }

    /**
     * {@inheritdoc}
     */
    public function Type(): string
    {
        return 'hint';
    }

    /**
     * Renders the field without the surrounding label/holder wrapper.
     *
     * This makes the field span the full width and suppresses the label,
     * matching the behaviour of LiteralField.
     *
     * {@inheritdoc}
     */
    public function FieldHolder($properties = []): mixed
    {
        return $this->Field($properties);
    }

    /**
     * Loads the required CSS asset and renders the field.
     *
     * {@inheritdoc}
     */
    public function Field($properties = []): mixed
    {
        Requirements::css('clesson-de/silverstripe-hints:client/admin/dist/bundle.css');

        return parent::Field($properties);
    }

    /**
     * HintField has no submittable value.
     *
     * {@inheritdoc}
     */
    public function Value(): mixed
    {
        return null;
    }

    /**
     * Returns a readonly clone of this field (already display-only).
     *
     * {@inheritdoc}
     */
    public function performReadonlyTransformation(): static
    {
        return clone $this;
    }

    /**
     * Returns a disabled clone of this field.
     *
     * {@inheritdoc}
     */
    public function performDisabledTransformation(): static
    {
        $clone = clone $this;
        $clone->setDisabled(true);

        return $clone;
    }
}

