<?php

namespace App\View\Components;

use Illuminate\View\Component;

class ArticleCard extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public $style;

    public $title;

    public $image;

    public $articleID;

    public $description;

    public function __construct($style, $title, $image, $articleID, $description)
    {
        $this->style = $style;
        $this->title = $title;
        $this->image = $image;
        $this->articleID = $articleID;
        $this->description = $description;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.article-card');
    }
}
