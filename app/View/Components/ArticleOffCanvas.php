<?php

namespace App\View\Components;

use Illuminate\View\Component;

class ArticleOffCanvas extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public $articleID;

    public $description;

    public $title;

    public function __construct($articleID, $description, $title)
    {
        $this->articleID = $articleID;
        $this->description = $description;
        $this->title = $title;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.article-off-canvas');
    }
}
