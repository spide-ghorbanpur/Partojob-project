<?php

namespace App\View\Components\WebPages\Icons;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Icon extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public        $name = '',
        public        $stroke = '1.5',
        public string $class = '',
        public string $secStrokeColor = '',
        public string $secStrokeColorHover = '',
        public string $secFillColorHover = '',
    )
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return match ($this->name) {
            'help' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 17 17" fill="none">
                <path fill-rule="evenodd"  d="M8.771,16.400 C4.390,16.400 0.870,12.881 0.870,8.500 C0.870,6.342 1.726,4.396 3.116,2.973 C3.136,2.948 3.145,2.920 3.168,2.897 C3.192,2.874 3.220,2.864 3.245,2.845 C4.667,1.455 6.613,0.599 8.771,0.599 C10.929,0.599 12.875,1.455 14.297,2.845 C14.322,2.864 14.350,2.874 14.373,2.897 C14.396,2.920 14.406,2.948 14.425,2.973 C15.815,4.395 16.672,6.342 16.672,8.500 C16.672,12.881 13.152,16.400 8.771,16.400 ZM12.799,13.533 L10.765,11.499 C10.197,11.873 9.514,12.091 8.771,12.091 C8.027,12.091 7.344,11.873 6.777,11.499 L4.743,13.533 C5.848,14.416 7.234,14.964 8.771,14.964 C10.308,14.964 11.694,14.416 12.799,13.533 ZM7.152,9.932 C7.189,9.958 7.229,9.974 7.263,10.008 C7.296,10.041 7.312,10.081 7.338,10.118 C7.715,10.450 8.210,10.654 8.771,10.654 C9.332,10.654 9.827,10.450 10.204,10.118 C10.230,10.081 10.246,10.041 10.279,10.008 C10.313,9.974 10.353,9.958 10.390,9.932 C10.722,9.555 10.926,9.061 10.926,8.500 C10.926,7.279 9.992,6.345 8.771,6.345 C7.550,6.345 6.616,7.279 6.616,8.500 C6.616,9.061 6.820,9.555 7.152,9.932 ZM2.306,8.500 C2.306,10.036 2.855,11.422 3.738,12.527 L5.771,10.493 C5.398,9.926 5.180,9.243 5.180,8.500 C5.180,7.756 5.398,7.073 5.772,6.506 L3.738,4.472 C2.855,5.577 2.306,6.963 2.306,8.500 ZM8.771,2.035 C7.234,2.035 5.848,2.583 4.743,3.466 L6.777,5.500 C7.345,5.126 8.028,4.908 8.771,4.908 C9.514,4.908 10.197,5.126 10.765,5.500 L12.798,3.466 C11.694,2.583 10.307,2.035 8.771,2.035 ZM13.804,4.472 L11.770,6.506 C12.144,7.073 12.362,7.756 12.362,8.500 C12.362,9.243 12.144,9.926 11.770,10.493 L13.804,12.527 C14.687,11.422 15.235,10.036 15.235,8.500 C15.235,6.963 14.687,5.577 13.804,4.472 Z"/>
            </svg>',
            'logout' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-width="2" d="M17.44 14.62L20 12.06 17.44 9.5M9.76 12.06h10.17M11.76 20c-4.42 0-8-3-8-8s3.58-8 8-8"></path>
            </svg>',
            'arrow-down' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 8 9" fill="none">
                <path d="M6.47344 3.56328L4.43594 5.60078C4.19531 5.84141 3.80156 5.84141 3.56094 5.60078L1.52344 3.56328" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>',
            'arrow-left' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 4 7" fill="none">
                <path fill-rule="evenodd" d="M1.935,3.509 L3.762,1.683 C4.075,1.369 4.075,0.878 3.762,0.564 L3.761,0.564 C3.448,0.251 2.956,0.250 2.643,0.564 L0.257,2.949 C-0.056,3.263 -0.056,3.755 0.257,4.069 L2.643,6.454 C2.799,6.611 3.001,6.688 3.202,6.688 C3.403,6.688 3.605,6.610 3.762,6.453 C4.075,6.140 4.075,5.649 3.761,5.335 L1.935,3.509 Z"/>
            </svg>',
            'dashboard' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M5 10h2c2 0 3-1 3-3V5c0-2-1-3-3-3H5C3 2 2 3 2 5v2c0 2 1 3 3 3ZM17 10h2c2 0 3-1 3-3V5c0-2-1-3-3-3h-2c-2 0-3 1-3 3v2c0 2 1 3 3 3ZM17 22h2c2 0 3-1 3-3v-2c0-2-1-3-3-3h-2c-2 0-3 1-3 3v2c0 2 1 3 3 3ZM5 22h2c2 0 3-1 3-3v-2c0-2-1-3-3-3H5c-2 0-3 1-3 3v2c0 2 1 3 3 3Z" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'personal' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M17 21H7c-4 0-5-1-5-5V8c0-4 1-5 5-5h10c4 0 5 1 5 5v8c0 4-1 5-5 5ZM14 8h5M15 12h4M17 16h2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M8.5 11.29a1.81 1.81 0 1 0 0-3.62 1.81 1.81 0 0 0 0 3.62ZM12 16.33a3.02 3.02 0 0 0-2.74-2.72 7.72 7.72 0 0 0-1.52 0A3.03 3.03 0 0 0 5 16.33" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'job' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M8 22h8c4.02 0 4.74-1.61 4.95-3.57l.75-8C21.97 7.99 21.27 6 17 6H7c-4.27 0-4.97 1.99-4.7 4.43l.75 8C3.26 20.39 3.98 22 8 22ZM8 6v-.8C8 3.43 8 2 11.2 2h1.6C16 2 16 3.43 16 5.2V6"  stroke-width="' . $this->stroke . '" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M14 13v1.02c0 1.09-.01 1.98-2 1.98-1.98 0-2-.88-2-1.97V13c0-1 0-1 1-1h2c1 0 1 0 1 1ZM21.65 11A16.484 16.484 0 0 1 14 14.02M2.62 11.27c2.25 1.54 4.79 2.47 7.38 2.76" stroke-width="' . $this->stroke . '" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'setting' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M9 22h6c5 0 7-2 7-7V9c0-5-2-7-7-7H9C4 2 2 4 2 9v6c0 5 2 7 7 7Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M15.57 18.5v-3.9M15.57 7.45V5.5M15.57 12.65a2.6 2.6 0 1 0 0-5.2 2.6 2.6 0 0 0 0 5.2ZM8.43 18.5v-1.95M8.43 9.4V5.5M8.43 16.55a2.6 2.6 0 1 0 0-5.2 2.6 2.6 0 0 0 0 5.2Z" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'setting2' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M2 12.88v-1.76c0-1.04.85-1.9 1.9-1.9 1.81 0 2.55-1.28 1.64-2.85-.52-.9-.21-2.07.7-2.59l1.73-.99c.79-.47 1.81-.19 2.28.6l.11.19c.9 1.57 2.38 1.57 3.29 0l.11-.19c.47-.79 1.49-1.07 2.28-.6l1.73.99c.91.52 1.22 1.69.7 2.59-.91 1.57-.17 2.85 1.64 2.85 1.04 0 1.9.85 1.9 1.9v1.76c0 1.04-.85 1.9-1.9 1.9-1.81 0-2.55 1.28-1.64 2.85.52.91.21 2.07-.7 2.59l-1.73.99c-.79.47-1.81.19-2.28-.6l-.11-.19c-.9-1.57-2.38-1.57-3.29 0l-.11.19c-.47.79-1.49 1.07-2.28.6l-1.73-.99a1.899 1.899 0 0 1-.7-2.59c.91-1.57.17-2.85-1.64-2.85-1.05 0-1.9-.86-1.9-1.9Z" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'export' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 11l8.2-8.2M22 6.8V2h-4.8M11 2H9C4 2 2 4 2 9v6c0 5 2 7 7 7h6c5 0 7-2 7-7v-2"></path>
            </svg>',
            'my-user' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M18.14 21.62c-.88.26-1.92.38-3.14.38H9c-1.22 0-2.26-.12-3.14-.38.22-2.6 2.89-4.65 6.14-4.65 3.25 0 5.92 2.05 6.14 4.65Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M15 2H9C4 2 2 4 2 9v6c0 3.78 1.14 5.85 3.86 6.62.22-2.6 2.89-4.65 6.14-4.65 3.25 0 5.92 2.05 6.14 4.65C20.86 20.85 22 18.78 22 15V9c0-5-2-7-7-7Zm-3 12.17c-1.98 0-3.58-1.61-3.58-3.59C8.42 8.6 10.02 7 12 7s3.58 1.6 3.58 3.58-1.6 3.59-3.58 3.59Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M15.58 10.58c0 1.98-1.6 3.59-3.58 3.59s-3.58-1.61-3.58-3.59C8.42 8.6 10.02 7 12 7s3.58 1.6 3.58 3.58Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'user' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10ZM20.59 22c0-3.87-3.85-7-8.59-7s-8.59 3.13-8.59 7" stroke-width="' . $this->stroke . '" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'user-2' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M21.08 8.58v6.84c0 1.12-.6 2.16-1.57 2.73l-5.94 3.43c-.97.56-2.17.56-3.15 0l-5.94-3.43a3.15 3.15 0 0 1-1.57-2.73V8.58c0-1.12.6-2.16 1.57-2.73l5.94-3.43c.97-.56 2.17-.56 3.15 0l5.94 3.43c.97.57 1.57 1.6 1.57 2.73Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M12 11a2.33 2.33 0 1 0 0-4.66A2.33 2.33 0 0 0 12 11ZM16 16.66c0-1.8-1.79-3.26-4-3.26s-4 1.46-4 3.26" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'user-edit' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Z"></path><path opacity=".4" d="M12 14.5c-5.01 0-9.09 3.36-9.09 7.5 0 .28.22.5.5.5h17.18c.28 0 .5-.22.5-.5 0-4.14-4.08-7.5-9.09-7.5Z"></path><path d="M21.431 14.74c-.9-.9-1.61-.61-2.22 0l-3.54 3.54c-.14.14-.27.4-.3.59l-.19 1.35c-.07.49.27.83.76.76l1.35-.19c.19-.03.46-.16.59-.3l3.54-3.54c.62-.6.91-1.31.01-2.21Z"></path>
            </svg>',
            'edit' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M11 2H9C4 2 2 4 2 9v6c0 5 2 7 7 7h6c5 0 7-2 7-7v-2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M16.04 3.02 8.16 10.9c-.3.3-.6.89-.66 1.32l-.43 3.01c-.16 1.09.61 1.85 1.7 1.7l3.01-.43c.42-.06 1.01-.36 1.32-.66l7.88-7.88c1.36-1.36 2-2.94 0-4.94-2-2-3.58-1.36-4.94 0Z" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M14.91 4.15a7.144 7.144 0 0 0 4.94 4.94" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'link' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M3.27 12A5.46 5.46 0 0 1 2 8.5C2 5.48 4.47 3 7.5 3h5C15.52 3 18 5.48 18 8.5S15.53 14 12.5 14H10" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M20.73 12A5.46 5.46 0 0 1 22 15.5c0 3.02-2.47 5.5-5.5 5.5h-5C8.48 21 6 18.52 6 15.5S8.47 10 11.5 10H14" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'book' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M22 16.74V4.67c0-1.2-.98-2.09-2.17-1.99h-.06c-2.1.18-5.29 1.25-7.07 2.37l-.17.11c-.29.18-.77.18-1.06 0l-.25-.15C9.44 3.9 6.26 2.84 4.16 2.67 2.97 2.57 2 3.47 2 4.66v12.08c0 .96.78 1.86 1.74 1.98l.29.04c2.17.29 5.52 1.39 7.44 2.44l.04.02c.27.15.7.15.96 0 1.92-1.06 5.28-2.17 7.46-2.46l.33-.04c.96-.12 1.74-1.02 1.74-1.98ZM12 5.49v15M7.75 8.49H5.5M8.5 11.49h-3" stroke-width="' . $this->stroke . '" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'company' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M13 22H5c-2 0-3-1-3-3v-8c0-2 1-3 3-3h5v11c0 2 1 3 3 3ZM10.11 4c-.08.3-.11.63-.11 1v3H5V6c0-1.1.9-2 2-2h3.11ZM14 8v5M18 8v5M17 17h-2c-.55 0-1 .45-1 1v4h4v-4c0-.55-.45-1-1-1ZM6 13v4"  stroke-width="' . $this->stroke . '" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M10 19V5c0-2 1-3 3-3h6c2 0 3 1 3 3v14c0 2-1 3-3 3h-6c-2 0-3-1-3-3Z" stroke-width="' . $this->stroke . '" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'teacher' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M10.05 2.53 4.03 6.46c-1.93 1.26-1.93 4.08 0 5.34l6.02 3.93c1.08.71 2.86.71 3.94 0l5.99-3.93c1.92-1.26 1.92-4.07 0-5.33l-5.99-3.93c-1.08-.72-2.86-.72-3.94-.01Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="m5.63 13.08-.01 4.69c0 1.27.98 2.63 2.18 3.03l3.19 1.06c.55.18 1.46.18 2.02 0l3.19-1.06c1.2-.4 2.18-1.76 2.18-3.03v-4.64M21.4 15V9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'translate' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="m19.06 18.67-2.14-4.27-2.14 4.27M15.17 17.91h3.52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M16.92 22a5.08 5.08 0 1 1 .002-10.162A5.08 5.08 0 0 1 16.92 22ZM5.02 2h3.92c2.07 0 3.07 1 3.02 3.02v3.92c.05 2.07-.95 3.07-3.02 3.02H5.02C3 12 2 11 2 8.93V5.01C2 3 3 2 5.02 2ZM9.01 5.85H4.95M6.97 5.17v.68" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M7.99 5.84c0 1.75-1.37 3.17-3.05 3.17" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9.01 9.01c-.73 0-1.39-.39-1.85-1.01M2 15c0 3.87 3.13 7 7 7l-1.05-1.75M22 9c0-3.87-3.13-7-7-7l1.05 1.75" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'info' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M10.75 2.45c.7-.59 1.83-.59 2.51 0l1.58 1.35c.3.25.87.46 1.27.46h1.7c1.06 0 1.93.87 1.93 1.93v1.7c0 .4.21.96.46 1.26l1.35 1.58c.59.7.59 1.83 0 2.51l-1.35 1.58c-.25.3-.46.86-.46 1.26v1.7c0 1.06-.87 1.93-1.93 1.93h-1.7c-.4 0-.96.21-1.26.46l-1.58 1.35c-.7.59-1.83.59-2.51 0l-1.58-1.35c-.3-.25-.87-.46-1.26-.46H6.17c-1.06 0-1.93-.87-1.93-1.93v-1.71c0-.39-.2-.96-.45-1.25l-1.35-1.59c-.58-.69-.58-1.81 0-2.5l1.35-1.59c.25-.3.45-.86.45-1.25V6.2c0-1.06.87-1.93 1.93-1.93H7.9c.4 0 .96-.21 1.26-.46l1.59-1.36ZM12 8.13v4.83" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M11.995 16h.009" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'award' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M4.26 11.02v4.97c0 1.82 0 1.82 1.72 2.98l4.73 2.73c.71.41 1.87.41 2.58 0l4.73-2.73c1.72-1.16 1.72-1.16 1.72-2.98v-4.97c0-1.82 0-1.82-1.72-2.98l-4.73-2.73c-.71-.41-1.87-.41-2.58 0L5.98 8.04C4.26 9.2 4.26 9.2 4.26 11.02Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M17.5 7.63V5c0-2-1-3-3-3h-5c-2 0-3 1-3 3v2.56M12.63 10.99l.57.89c.09.14.29.28.44.32l1.02.26c.63.16.8.7.39 1.2l-.67.81c-.1.13-.18.36-.17.52l.06 1.05c.04.65-.42.98-1.02.74l-.98-.39a.863.863 0 0 0-.55 0l-.98.39c-.6.24-1.06-.1-1.02-.74l.06-1.05c.01-.16-.07-.4-.17-.52l-.67-.81c-.41-.5-.24-1.04.39-1.2l1.02-.26c.16-.04.36-.19.44-.32l.57-.89c.36-.54.92-.54 1.27 0Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'cup' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M12.15 16.5v2.1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M7.15 22h10v-1c0-1.1-.9-2-2-2h-6c-1.1 0-2 .9-2 2v1Z" stroke-width="2" stroke-miterlimit="10"></path><path d="M6.15 22h12M12 16c-3.87 0-7-3.13-7-7V6c0-2.21 1.79-4 4-4h6c2.21 0 4 1.79 4 4v3c0 3.87-3.13 7-7 7Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M5.47 11.65c-.75-.24-1.41-.68-1.93-1.2-.9-1-1.5-2.2-1.5-3.6s1.1-2.5 2.5-2.5h.65c-.2.46-.3.97-.3 1.5v3c0 1 .21 1.94.58 2.8ZM18.53 11.65c.75-.24 1.41-.68 1.93-1.2.9-1 1.5-2.2 1.5-3.6s-1.1-2.5-2.5-2.5h-.65c.2.46.3.97.3 1.5v3c0 1-.21 1.94-.58 2.8Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'like' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="m7.48 18.35 3.1 2.4c.4.4 1.3.6 1.9.6h3.8c1.2 0 2.5-.9 2.8-2.1l2.4-7.3c.5-1.4-.4-2.6-1.9-2.6h-4c-.6 0-1.1-.5-1-1.2l.5-3.2c.2-.9-.4-1.9-1.3-2.2-.8-.3-1.8.1-2.2.7l-4.1 6.1" stroke-width="2" stroke-miterlimit="10"></path><path d="M2.38 18.35v-9.8c0-1.4.6-1.9 2-1.9h1c1.4 0 2 .5 2 1.9v9.8c0 1.4-.6 1.9-2 1.9h-1c-1.4 0-2-.5-2-1.9Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'like-fill' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path opacity=".4" d="M21.65 10.03c-.39-.56-1.08-.88-1.87-.88h-4.1c-.27 0-.52-.11-.69-.31-.18-.2-.25-.48-.21-.77l.51-3.28c.22-.98-.43-2.08-1.41-2.41-.91-.34-1.98.12-2.41.77L7.25 9.42l-.12.2v8.84l.15.15 3.17 2.45c.42.42 1.37.65 2.04.65h3.9c1.34 0 2.69-1.01 2.99-2.24l2.46-7.49c.26-.71.19-1.4-.19-1.95Z" ></path><path d="M5.21 6.379H4.18c-1.55 0-2.18.6-2.18 2.08v10.06c0 1.48.63 2.08 2.18 2.08h1.03c1.55 0 2.18-.6 2.18-2.08V8.459c0-1.48-.63-2.08-2.18-2.08Z"></path>
            </svg>',
            'dislike-fill' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path opacity=".4" d="M2.349 13.961c.39.56 1.08.88 1.87.88h4.1c.27 0 .52.11.69.31.18.2.25.48.21.77l-.51 3.28c-.22.98.43 2.08 1.41 2.41.91.34 1.98-.12 2.41-.77l4.21-6.27.12-.2v-8.84l-.15-.15-3.17-2.45c-.42-.42-1.37-.65-2.04-.65h-3.9c-1.34 0-2.69 1.01-2.99 2.24l-2.46 7.49c-.25.71-.18 1.41.2 1.95Z" ></path><path d="M18.79 17.608h1.03c1.55 0 2.18-.6 2.18-2.08V5.478c0-1.48-.63-2.08-2.18-2.08h-1.03c-1.55 0-2.18.6-2.18 2.08v10.06c0 1.47.63 2.07 2.18 2.07Z" ></path>
            </svg>',
            'close' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="m9.17 14.83 5.66-5.66M14.83 14.83 9.17 9.17M9 22h6c5 0 7-2 7-7V9c0-5-2-7-7-7H9C4 2 2 4 2 9v6c0 5 2 7 7 7Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'close-2' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none" stroke-width="' . $this->stroke . '" stroke-linecap="round" >
¬                <path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18 6l-12 12" /><path d="M6 6l12 12" />
            </svg>',
            'add' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M8 12h8M12 16V8M9 22h6c5 0 7-2 7-7V9c0-5-2-7-7-7H9C4 2 2 4 2 9v6c0 5 2 7 7 7Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'add-2' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M6 12h12M12 18V6" stroke-width="' . $this->stroke . '" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'tick' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none"  stroke-linecap="round"  stroke-linejoin="round" stroke-width="' . $this->stroke . '">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" />
            </svg>',
            'tick-2' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 16 16" fill="none"  stroke-linecap="round"  stroke-linejoin="round" stroke-width="' . $this->stroke . '">
                <path fill-rule="evenodd" d="M0.733,8.231 C0.733,8.146 0.733,8.062 0.733,7.978 C1.221,7.562 1.707,7.145 2.196,6.731 C2.353,6.598 2.383,6.446 2.315,6.252 C2.142,5.756 1.978,5.257 1.815,4.757 C1.675,4.331 1.706,4.281 2.152,4.192 C2.657,4.091 3.161,3.981 3.668,3.895 C3.903,3.855 4.006,3.740 4.047,3.511 C4.147,2.953 4.277,2.399 4.373,1.841 C4.421,1.564 4.548,1.519 4.789,1.606 C5.324,1.797 5.863,1.976 6.398,2.163 C6.574,2.226 6.722,2.221 6.853,2.068 C7.275,1.572 7.701,1.080 8.126,0.585 C8.210,0.585 8.294,0.585 8.379,0.585 C8.784,1.056 9.196,1.517 9.590,1.995 C9.747,2.187 9.904,2.241 10.137,2.156 C10.661,1.965 11.191,1.794 11.715,1.606 C11.957,1.519 12.084,1.564 12.131,1.840 C12.228,2.399 12.359,2.952 12.458,3.511 C12.499,3.740 12.602,3.855 12.836,3.895 C13.334,3.980 13.827,4.087 14.321,4.186 C14.809,4.282 14.834,4.322 14.681,4.786 C14.519,5.276 14.359,5.765 14.190,6.252 C14.122,6.444 14.151,6.597 14.309,6.731 C14.798,7.145 15.284,7.562 15.771,7.978 C15.771,8.062 15.771,8.146 15.771,8.231 C15.284,8.648 14.798,9.064 14.309,9.480 C14.152,9.612 14.122,9.766 14.190,9.959 C14.359,10.445 14.520,10.934 14.681,11.424 C14.834,11.887 14.808,11.928 14.321,12.024 C13.867,12.114 13.416,12.225 12.959,12.285 C12.618,12.329 12.480,12.494 12.430,12.822 C12.351,13.342 12.218,13.853 12.131,14.370 C12.084,14.648 11.957,14.691 11.716,14.605 C11.181,14.413 10.642,14.235 10.107,14.047 C9.931,13.985 9.783,13.988 9.652,14.141 C9.230,14.638 8.804,15.130 8.379,15.624 C8.294,15.624 8.210,15.624 8.126,15.624 C7.701,15.130 7.275,14.638 6.853,14.141 C6.722,13.988 6.574,13.985 6.399,14.047 C5.863,14.235 5.324,14.413 4.789,14.604 C4.548,14.691 4.421,14.645 4.373,14.369 C4.277,13.810 4.147,13.256 4.047,12.698 C4.006,12.470 3.903,12.353 3.668,12.314 C3.161,12.228 2.657,12.120 2.152,12.017 C1.706,11.928 1.675,11.879 1.815,11.452 C1.975,10.962 2.136,10.474 2.308,9.989 C2.384,9.771 2.353,9.607 2.173,9.456 C1.689,9.052 1.213,8.640 0.733,8.231 ZM11.994,6.476 C11.925,6.277 11.744,6.118 11.580,5.949 C11.019,5.373 11.017,5.372 10.463,5.913 C9.271,7.077 9.495,6.838 8.298,7.998 C7.036,9.220 7.405,9.216 6.155,7.995 C5.401,7.259 5.415,7.259 4.691,8.045 C4.462,8.293 4.421,8.484 4.673,8.742 C5.375,9.462 6.069,10.192 6.752,10.932 C7.056,11.261 7.296,11.254 7.618,10.937 C9.465,9.105 9.916,8.700 11.772,6.877 C11.874,6.777 11.998,6.686 11.994,6.476 Z"/>
            </svg>',
            'delete' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M21 5.98c-3.33-.33-6.68-.5-10.02-.5-1.98 0-3.96.1-5.94.3L3 5.98M8.5 4.97l.22-1.31C8.88 2.71 9 2 10.69 2h2.62c1.69 0 1.82.75 1.97 1.67l.22 1.3M18.85 9.14l-.65 10.07C18.09 20.78 18 22 15.21 22H8.79C6 22 5.91 20.78 5.8 19.21L5.15 9.14M10.33 16.5h3.33M9.5 12.5h5" stroke-width="' . $this->stroke . '" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'reload' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="' . $this->stroke . '" d="M14.55 21.67C18.84 20.54 22 16.64 22 12c0-5.52-4.44-10-10-10C5.33 2 2 7.56 2 7.56m0 0V3m0 4.56H6.44"></path><path stroke-dasharray="3 3" stroke-linecap="round" stroke-linejoin="round" stroke-width="' . $this->stroke . '" d="M2 12c0 5.52 4.48 10 10 10"></path>
            </svg>',
            'repeat' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-width="'. $this->stroke .'" d="M3.58 5.16h13.84c1.66 0 3 1.34 3 3v3.32"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-width="' . $this->stroke . '" d="M6.74 2L3.58 5.16l3.16 3.16M20.42 18.84H6.58c-1.66 0-3-1.34-3-3v-3.32"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-width="' . $this->stroke . '" d="M17.26 22l3.16-3.16-3.16-3.16"></path>
            </svg>',
            'stop' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M12 22c5.52 0 10-4.48 10-10S17.52 2 12 2 2 6.48 2 12s4.48 10 10 10ZM18.9 5l-14 14" stroke-width="' . $this->stroke . '" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'eye' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M15.58 12c0 1.98-1.6 3.58-3.58 3.58S8.42 13.98 8.42 12s1.6-3.58 3.58-3.58 3.58 1.6 3.58 3.58Z" stroke-width="' . $this->stroke . '" stroke-linecap="round" stroke-linejoin="round"></path><path d="M12 20.27c3.53 0 6.82-2.08 9.11-5.68.9-1.41.9-3.78 0-5.19-2.29-3.6-5.58-5.68-9.11-5.68-3.53 0-6.82 2.08-9.11 5.68-.9 1.41-.9 3.78 0 5.19 2.29 3.6 5.58 5.68 9.11 5.68Z" stroke-width="' . $this->stroke . '" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'whatsapp' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M6.9 20.6c1.5.9 3.3 1.4 5.1 1.4 5.5 0 10-4.5 10-10S17.5 2 12 2 2 6.5 2 12c0 1.8.5 3.5 1.3 5l-.86 3.306a1 1 0 0 0 1.243 1.213L6.9 20.6Z" stroke-width="' . $this->stroke . '" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M16.5 14.848c0 .162-.036.329-.113.491a1.856 1.856 0 0 1-.306.459c-.221.243-.464.418-.74.531-.27.113-.563.171-.878.171-.46 0-.951-.108-1.47-.328a7.922 7.922 0 0 1-1.55-.892 12.95 12.95 0 0 1-1.478-1.26 12.79 12.79 0 0 1-1.257-1.471 8.02 8.02 0 0 1-.884-1.534C7.608 10.5 7.5 10.01 7.5 9.543c0-.306.054-.598.162-.868.108-.275.28-.527.519-.752.288-.284.603-.423.937-.423.126 0 .252.027.365.081.117.054.22.135.302.252l1.046 1.472c.08.112.14.216.18.315.04.094.063.189.063.274a.61.61 0 0 1-.095.32 1.53 1.53 0 0 1-.252.319l-.343.356a.24.24 0 0 0-.072.18c0 .035.005.067.014.103.013.036.027.063.036.09.08.149.22.342.419.576.203.234.419.473.653.711.244.239.478.459.717.662.234.197.428.332.581.413l.082.037a.311.311 0 0 0 .112.018.248.248 0 0 0 .185-.077l.342-.338c.113-.112.221-.197.325-.252a.6.6 0 0 1 .32-.094.72.72 0 0 1 .275.059c.099.04.203.098.315.175l1.492 1.058a.683.683 0 0 1 .248.287.921.921 0 0 1 .072.351Z" stroke-width="' . $this->stroke . '" stroke-miterlimit="10"></path>
            </svg>',
            'whatsapp-2' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path opacity=".4" d="M6.94 20.63C8.43 21.5 10.16 22 12 22c5.63 0 10.31-4.97 9.98-10.59-.34-5.8-5.61-10.27-11.68-9.27-4.18.69-7.53 4.08-8.18 8.26-.38 2.42.12 4.71 1.21 6.6l-.89 3.31c-.2.75.49 1.43 1.23 1.22l3.27-.9Z" ></path><path d="M17 15.17c0 .18-.04.37-.13.55a2.279 2.279 0 0 1-1.16 1.1c-.3.13-.63.19-.98.19-.51 0-1.06-.12-1.63-.37-.58-.25-1.15-.58-1.72-.99-.58-.42-1.12-.89-1.64-1.4a14.3 14.3 0 0 1-1.4-1.64c-.41-.57-.74-1.14-.98-1.71C7.12 10.33 7 9.78 7 9.26c0-.34.06-.67.18-.97.12-.31.31-.59.58-.84.32-.32.67-.47 1.04-.47.14 0 .28.03.41.09.13.06.25.15.34.28L10.7 9c.09.13.16.24.2.35.05.11.07.21.07.31 0 .12-.04.24-.11.36s-.16.24-.28.36l-.38.4c-.06.06-.08.12-.08.2 0 .04.01.08.02.12.02.04.03.07.04.1.09.17.25.38.47.64a13.482 13.482 0 0 0 1.53 1.53c.26.22.48.37.65.46.03.01.06.03.09.04.04.02.08.02.13.02.09 0 .15-.03.21-.09l.38-.38c.13-.13.25-.22.36-.28.12-.07.23-.11.36-.11.1 0 .2.02.31.07.11.05.23.11.35.2l1.66 1.18c.13.09.22.2.28.32.01.11.04.23.04.37Z" ></path>
            </svg>',
            'facebook' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M14 9.3v2.9h2.6c.2 0 .3.2.3.4l-.4 1.9c0 .1-.2.2-.3.2H14V22h-3v-7.2H9.3c-.2 0-.3-.1-.3-.3v-1.9c0-.2.1-.3.3-.3H11V9c0-1.7 1.3-3 3-3h2.7c.2 0 .3.1.3.3v2.4c0 .2-.1.3-.3.3h-2.4c-.2 0-.3.1-.3.3Z" stroke-width="' . $this->stroke . '" stroke-miterlimit="10" stroke-linecap="round"></path><path d="M15 22H9c-5 0-7-2-7-7V9c0-5 2-7 7-7h6c5 0 7 2 7 7v6c0 5-2 7-7 7Z" stroke-width="' . $this->stroke . '" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'instagram' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M9 22h6c5 0 7-2 7-7V9c0-5-2-7-7-7H9C4 2 2 4 2 9v6c0 5 2 7 7 7Z" stroke-width="' . $this->stroke . '" stroke-linecap="round" stroke-linejoin="round"></path><path d="M12 15.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z" stroke-width="' . $this->stroke . '" stroke-linecap="round" stroke-linejoin="round"></path><path d="M17.636 7h.012" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'linkedin' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <svg stroke-width="' . $this->stroke . '" stroke-linecap="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 11v5" /><path d="M8 8v.01" /><path d="M12 16v-5" /><path d="M16 16v-3a2 2 0 1 0 -4 0" /><path d="M3 7a4 4 0 0 1 4 -4h10a4 4 0 0 1 4 4v10a4 4 0 0 1 -4 4h-10a4 4 0 0 1 -4 -4z" /></svg>
            </svg>',
            'telegram' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <svg stroke-width="1.5"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-brand-telegram"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 10l-4 4l6 6l4 -16l-18 7l4 2l2 6l3 -4" /></svg>
            </svg>',
            'x-social' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <svg stroke-width="1.5"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-brand-x"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 4l11.733 16h4.267l-11.733 -16z" /><path d="M4 20l6.768 -6.768m2.46 -2.46l6.772 -6.772" /></svg>
            </svg>',
            'lock' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M6 10V8c0-3.31 1-6 6-6s6 2.69 6 6v2M17 22H7c-4 0-5-1-5-5v-2c0-4 1-5 5-5h10c4 0 5 1 5 5v2c0 4-1 5-5 5Z" stroke-width="' . $this->stroke . '" stroke-linecap="round" stroke-linejoin="round"></path><path d="M15.996 16h.01M11.995 16h.01M7.995 16h.008" stroke-width="' . $this->stroke . '" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'clock' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path opacity=".4" d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10Z" ></path><path d="M15.71 15.932a.67.67 0 0 1-.38-.11l-3.1-1.85c-.77-.46-1.34-1.47-1.34-2.36v-4.1c0-.41.34-.75.75-.75s.75.34.75.75v4.1c0 .36.3.89.61 1.07l3.1 1.85c.36.21.47.67.26 1.03a.77.77 0 0 1-.65.37Z"></path>
            </svg>',
            'clock-o' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M22 12c0 5.52-4.48 10-10 10S2 17.52 2 12 6.48 2 12 2s10 4.48 10 10Z"  stroke-width="' . $this->stroke . '" stroke-linecap="round" stroke-linejoin="round"></path><path d="m15.71 15.18-3.1-1.85c-.54-.32-.98-1.09-.98-1.72v-4.1"  stroke-width="' . $this->stroke . '" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'calender' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M8 2v3M16 2v3M3.5 9.09h17M21 8.5V17c0 3-1.5 5-5 5H8c-3.5 0-5-2-5-5V8.5c0-3 1.5-5 5-5h8c3.5 0 5 2 5 5Z" stroke-width="' . $this->stroke . '" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M11.995 13.7h.01M8.294 13.7h.01M8.294 16.7h.01" stroke-width="' . $this->stroke . '" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'chat' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M8.5 10.5h7M7 18.43h4l4.45 2.96a.997.997 0 0 0 1.55-.83v-2.13c3 0 5-2 5-5v-6c0-3-2-5-5-5H7c-3 0-5 2-5 5v6c0 3 2 5 5 5Z" stroke-width="' . $this->stroke . '" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'grid' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M22 8.52V3.98C22 2.57 21.36 2 19.77 2h-4.04c-1.59 0-2.23.57-2.23 1.98v4.53c0 1.42.64 1.98 2.23 1.98h4.04c1.59.01 2.23-.56 2.23-1.97ZM22 19.77v-4.04c0-1.59-.64-2.23-2.23-2.23h-4.04c-1.59 0-2.23.64-2.23 2.23v4.04c0 1.59.64 2.23 2.23 2.23h4.04c1.59 0 2.23-.64 2.23-2.23ZM10.5 8.52V3.98C10.5 2.57 9.86 2 8.27 2H4.23C2.64 2 2 2.57 2 3.98v4.53c0 1.42.64 1.98 2.23 1.98h4.04c1.59.01 2.23-.56 2.23-1.97ZM10.5 19.77v-4.04c0-1.59-.64-2.23-2.23-2.23H4.23c-1.59 0-2.23.64-2.23 2.23v4.04C2 21.36 2.64 22 4.23 22h4.04c1.59 0 2.23-.64 2.23-2.23Z" stroke-width="' . $this->stroke . '" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'print' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M7.25 7h9.5V5c0-2-.75-3-3-3h-3.5c-2.25 0-3 1-3 3v2ZM16 15v4c0 2-1 3-3 3h-2c-2 0-3-1-3-3v-4h8Z" stroke-width="' . $this->stroke . '" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M21 10v5c0 2-1 3-3 3h-2v-3H8v3H6c-2 0-3-1-3-3v-5c0-2 1-3 3-3h12c2 0 3 1 3 3ZM17 15H7M7 11h3" stroke-width="' . $this->stroke . '" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'search' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path d="M11 20a9 9 0 1 0 0-18 9 9 0 0 0 0 18ZM18.93 20.69c.53 1.6 1.74 1.76 2.67.36.85-1.28.29-2.33-1.25-2.33-1.14-.01-1.78.88-1.42 1.97Z" stroke-width="' . $this->stroke . '" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>',
            'call' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path opacity=".4" d="m11.79 14.21-3.27 3.27c-.36-.32-.71-.65-1.05-.99a28.414 28.414 0 0 1-2.79-3.27c-.82-1.14-1.48-2.28-1.96-3.41C2.24 8.67 2 7.58 2 6.54c0-.68.12-1.33.36-1.93.24-.61.62-1.17 1.15-1.67C4.15 2.31 4.85 2 5.59 2c.28 0 .56.06.81.18.26.12.49.3.67.56l2.32 3.27c.18.25.31.48.4.7.09.21.14.42.14.61 0 .24-.07.48-.21.71-.13.23-.32.47-.56.71l-.76.79c-.11.11-.16.24-.16.4 0 .08.01.15.03.23.03.08.06.14.08.2.18.33.49.76.93 1.28.45.52.93 1.05 1.45 1.58.36.35.71.69 1.06.99Z"></path><path d="M21.97 18.33a2.54 2.54 0 0 1-.25 1.09c-.17.36-.39.7-.68 1.02-.49.54-1.03.93-1.64 1.18-.01 0-.02.01-.03.01-.59.24-1.23.37-1.92.37-1.02 0-2.11-.24-3.26-.73s-2.3-1.15-3.44-1.98c-.39-.29-.78-.58-1.15-.89l3.27-3.27c.28.21.53.37.74.48.05.02.11.05.18.08.08.03.16.04.25.04.17 0 .3-.06.41-.17l.76-.75c.25-.25.49-.44.72-.56.23-.14.46-.21.71-.21.19 0 .39.04.61.13.22.09.45.22.7.39l3.31 2.35c.26.18.44.39.55.64.1.25.16.5.16.78Z"></path>
            </svg>',
            'email' => '
            <svg class="icon ' . $this->name . ' ' . $this->class . '" viewBox="0 0 24 24" fill="none">
                <path opacity=".4" d="M17 20.5H7c-3 0-5-1.5-5-5v-7c0-3.5 2-5 5-5h10c3 0 5 1.5 5 5v7c0 3.5-2 5-5 5Z"></path><path d="M11.999 12.872c-.84 0-1.69-.26-2.34-.79l-3.13-2.5a.748.748 0 0 1 .93-1.17l3.13 2.5c.76.61 2.05.61 2.81 0l3.13-2.5c.32-.26.8-.21 1.05.12.26.32.21.8-.12 1.05l-3.13 2.5c-.64.53-1.49.79-2.33.79Z"></path>
            </svg>',
            default => ''
        };
    }
}
