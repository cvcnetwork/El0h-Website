<?php
if( isset( $_GET['t'] ) )
{
    // https://en.wikipedia.org/wiki/List_of_language_names
    $lang_arr = [
        // Bambara
        'https://el0h.com/bam/' => [
            'lang' => 'Bamanankan',
            'languages' => [
                0 => [
                    'bambara',
                    'Bamanankan'
                ],
                1 => [
                    'english',
                    'English',
                    'link' => 'https://el0h.com/?t'
                ],
                2 => [
                    'french',
                    'Français',
                    'link' => 'https://el0h.com/fra/?t'
                ],
                3 => [
                    'fulani',
                    'Fuláni',
                    'link' => 'https://el0h.com/fuv/?t'
                ],
                4 => [
                    'hausa',
                    'ˈhaʊsə',
                    'link' => 'https://el0h.com/hau/?t'
                ],
                5 => [
                    'somali',
                    'Somaali',
                    'link' => 'https://el0h.com/som/?t'
                ],
                6 => [
                    'wolof',
                    'Wolof',
                    'link' => 'https://el0h.com/wol/?t'
                ],
            ]            
        ],
        // English
        'https://el0h.com/' => [
            'lang' => 'English',
            'languages' => [
                0 => [
                    'bambara',
                    'Bamanankan',
                    'link' => 'https://el0h.com/bam/?t'
                ],
                1 => [
                    'english',
                    'English'
                ],
                2 => [
                    'french',
                    'Français',
                    'link' => 'https://el0h.com/fra/?t'
                ],
                3 => [
                    'fulani',
                    'Fuláni',
                    'link' => 'https://el0h.com/fuv/?t'
                ],
                4 => [
                    'hausa',
                    'ˈhaʊsə',
                    'link' => 'https://el0h.com/hau/?t'
                ],
                5 => [
                    'somali',
                    'Somaali',
                    'link' => 'https://el0h.com/som/?t'
                ],
                6 => [
                    'wolof',
                    'Wolof',
                    'link' => 'https://el0h.com/wol/?t'
                ],
            ]            
        ],
        // French
        'https://el0h.com/fra/' => [
            'lang' => 'Français',
            'languages' => [
                0 => [
                    'bambara',
                    'Bamanankan',
                    'link' => 'https://el0h.com/bam/?t'
                ],
                1 => [
                    'english',
                    'English',
                    'link' => 'https://el0h.com/?t'
                ],
                2 => [
                    'french',
                    'Français'
                ],
                3 => [
                    'fulani',
                    'Fuláni',
                    'link' => 'https://el0h.com/fuv/?t'
                ],
                4 => [
                    'hausa',
                    'ˈhaʊsə',
                    'link' => 'https://el0h.com/hau/?t'
                ],
                5 => [
                    'somali',
                    'Somaali',
                    'link' => 'https://el0h.com/som/?t'
                ],
                6 => [
                    'wolof',
                    'Wolof',
                    'link' => 'https://el0h.com/wol/?t'
                ],
            ]            
        ],
        // Fulfulde, Nigerian (Fulani)
        'https://el0h.com/fuv/' => [
            'lang' => 'Fuláni',
            'languages' => [
                0 => [
                    'bambara',
                    'Bamanankan',
                    'link' => 'https://el0h.com/bam/?t'
                ],
                1 => [
                    'english',
                    'English',
                    'link' => 'https://el0h.com/?t'
                ],
                2 => [
                    'french',
                    'Français',
                    'link' => 'https://el0h.com/fra/?t'
                ],
                3 => [
                    'fulani',
                    'Fuláni'
                ],
                4 => [
                    'hausa',
                    'ˈhaʊsə',
                    'link' => 'https://el0h.com/hau/?t'
                ],
                5 => [
                    'somali',
                    'Somaali',
                    'link' => 'https://el0h.com/som/?t'
                ],
                6 => [
                    'wolof',
                    'Wolof',
                    'link' => 'https://el0h.com/wol/?t'
                ],
            ]            
        ],
        // Hausa
        'https://el0h.com/hau/' => [
            'lang' => 'ˈhaʊsə',
            'languages' => [
                0 => [
                    'bambara',
                    'Bamanankan',
                    'link' => 'https://el0h.com/bam/?t'
                ],
                1 => [
                    'english',
                    'English',
                    'link' => 'https://el0h.com/?t'
                ],
                2 => [
                    'french',
                    'Français',
                    'link' => 'https://el0h.com/fra/?t'
                ],
                3 => [
                    'fulani',
                    'Fuláni',
                    'link' => 'https://el0h.com/fuv/?t'
                ],
                4 => [
                    'hausa',
                    'ˈhaʊsə'
                ],
                5 => [
                    'somali',
                    'Somaali',
                    'link' => 'https://el0h.com/som/?t'
                ],
                6 => [
                    'wolof',
                    'Wolof',
                    'link' => 'https://el0h.com/wol/?t'
                ],
            ]            
        ],
        // Somali
        'https://el0h.com/som/' => [
            'lang' => 'Somaali',
            'languages' => [
                0 => [
                    'bambara',
                    'Bamanankan',
                    'link' => 'https://el0h.com/bam/?t'
                ],
                1 => [
                    'english',
                    'English',
                    'link' => 'https://el0h.com/?t'
                ],
                2 => [
                    'french',
                    'Français',
                    'link' => 'https://el0h.com/fra/?t'
                ],
                3 => [
                    'fulani',
                    'Fuláni',
                    'link' => 'https://el0h.com/fuv/?t'
                ],
                4 => [
                    'hausa',
                    'ˈhaʊsə',
                    'link' => 'https://el0h.com/hau/?t'
                ],
                5 => [
                    'somali',
                    'Somaali',
                ],
                6 => [
                    'wolof',
                    'Wolof',
                    'link' => 'https://el0h.com/wol/?t'
                ],
            ]            
        ],
        // Wolof
        'https://el0h.com/wol/' => [
            'lang' => 'Wolof',
            'languages' => [
                0 => [
                    'bambara',
                    'Bamanankan',
                    'link' => 'https://el0h.com/bam/?t'
                ],
                1 => [
                    'english',
                    'English',
                    'link' => 'https://el0h.com/?t'
                ],
                2 => [
                    'french',
                    'Français',
                    'link' => 'https://el0h.com/fra/?t'
                ],
                3 => [
                    'fulani',
                    'Fuláni',
                    'link' => 'https://el0h.com/fuv/?t'
                ],
                4 => [
                    'hausa',
                    'ˈhaʊsə',
                    'link' => 'https://el0h.com/hau/?t'
                ],
                5 => [
                    'somali',
                    'Somaali',
                    'link' => 'https://el0h.com/som/?t'
                ],
                6 => [
                    'wolof',
                    'Wolof'
                ],
            ]            
        ],
    ];

    $lang = $lang_arr[ $_SERVER[ 'SCRIPT_URI' ] ][ 'lang' ];

    $links = '';
    foreach( $lang_arr[ $_SERVER[ 'SCRIPT_URI' ] ][ 'languages' ] as $link )
    {
        if( isset( $link[ 'link' ] ) )
            $links .= '<a href="' . $link[ 'link' ] . '">' . $link[ 1 ] . '</a>';
        else $links .= '<a href="javascript:void(0);" class="active">' . $link[ 1 ] . '</a>';
    }
?>
  <div class="dropdown">
        <div class="dropbtn"><b><?php echo $lang; ?></b> <i class="arrow-down"></i></div>
    
        <?php /*<div class="triangle"></div>*/ ?>
        <div class="dropdown-content">
            <?php echo $links; ?>
        </div>
    </div>
<?php
}
else
{
    // https://en.wikipedia.org/wiki/List_of_language_names
    $lang_arr = [
        // Bambara
        'https://el0h.com/bam/' => [
            'lang' => 'Bamanankan',
            'languages' => [
                0 => [
                    'bambara',
                    'Bamanankan'
                ],
                1 => [
                    'english',
                    'English',
                    'link' => 'https://el0h.com/'
                ],
                2 => [
                    'french',
                    'Français',
                    'link' => 'https://el0h.com/fra/'
                ],
                3 => [
                    'fulani',
                    'Fuláni',
                    'link' => 'https://el0h.com/fuv/'
                ],
                4 => [
                    'hausa',
                    'ˈhaʊsə',
                    'link' => 'https://el0h.com/hau/'
                ],
                5 => [
                    'somali',
                    'Somaali',
                    'link' => 'https://el0h.com/som/'
                ],
                6 => [
                    'wolof',
                    'Wolof',
                    'link' => 'https://el0h.com/wol/'
                ],
            ]            
        ],
        // English
        'https://el0h.com/' => [
            'lang' => 'English',
            'languages' => [
                0 => [
                    'bambara',
                    'Bamanankan',
                    'link' => 'https://el0h.com/bam/'
                ],
                1 => [
                    'english',
                    'English'
                ],
                2 => [
                    'french',
                    'Français',
                    'link' => 'https://el0h.com/fra'
                ],
                3 => [
                    'fulani',
                    'Fuláni',
                    'link' => 'https://el0h.com/fuv/'
                ],
                4 => [
                    'hausa',
                    'ˈhaʊsə',
                    'link' => 'https://el0h.com/hau'
                ],
                5 => [
                    'somali',
                    'Somaali',
                    'link' => 'https://el0h.com/som'
                ],
                6 => [
                    'wolof',
                    'Wolof',
                    'link' => 'https://el0h.com/wol/'
                ],
            ]            
        ],
        // French
        'https://el0h.com/fra/' => [
            'lang' => 'Français',
            'languages' => [
                0 => [
                    'bambara',
                    'Bamanankan',
                    'link' => 'https://el0h.com/bam/'
                ],
                1 => [
                    'english',
                    'English',
                    'link' => 'https://el0h.com'
                ],
                2 => [
                    'french',
                    'Français'
                ],
                3 => [
                    'fulani',
                    'Fuláni',
                    'link' => 'https://el0h.com/fuv/'
                ],
                4 => [
                    'hausa',
                    'ˈhaʊsə',
                    'link' => 'https://el0h.com/hau'
                ],
                5 => [
                    'somali',
                    'Somaali',
                    'link' => 'https://el0h.com/som'
                ],
                6 => [
                    'wolof',
                    'Wolof',
                    'link' => 'https://el0h.com/wol/'
                ],
            ]            
        ],
        // Fulfulde, Nigerian (Fulani)
        'https://el0h.com/fuv/' => [
            'lang' => 'Fuláni',
            'languages' => [
                0 => [
                    'bambara',
                    'Bamanankan',
                    'link' => 'https://el0h.com/bam/'
                ],
                1 => [
                    'english',
                    'English',
                    'link' => 'https://el0h.com'
                ],
                2 => [
                    'french',
                    'Français',
                    'link' => 'https://el0h.com/fra'
                ],
                3 => [
                    'fulani',
                    'Fuláni'
                ],
                4 => [
                    'hausa',
                    'ˈhaʊsə',
                    'link' => 'https://el0h.com/hau'
                ],
                5 => [
                    'somali',
                    'Somaali',
                    'link' => 'https://el0h.com/som'
                ],
                6 => [
                    'wolof',
                    'Wolof'
                ],
            ]            
        ],
        // Hausa
        'https://el0h.com/hau/' => [
            'lang' => 'ˈhaʊsə',
            'languages' => [
                0 => [
                    'bambara',
                    'Bamanankan',
                    'link' => 'https://el0h.com/bam/'
                ],
                1 => [
                    'english',
                    'English',
                    'link' => 'https://el0h.com'
                ],
                2 => [
                    'french',
                    'Français',
                    'link' => 'https://el0h.com/fra'
                ],
                3 => [
                    'fulani',
                    'Fuláni',
                    'link' => 'https://el0h.com/fuv/'
                ],
                4 => [
                    'hausa',
                    'ˈhaʊsə'
                ],
                5 => [
                    'somali',
                    'Somaali',
                    'link' => 'https://el0h.com/som'
                ],
                6 => [
                    'wolof',
                    'Wolof',
                    'link' => 'https://el0h.com/wol/'
                ],
            ]            
        ],
        // Somali
        'https://el0h.com/som/' => [
            'lang' => 'Somaali',
            'languages' => [
                0 => [
                    'bambara',
                    'Bamanankan',
                    'link' => 'https://el0h.com/bam/'
                ],
                1 => [
                    'english',
                    'English',
                    'link' => 'https://el0h.com'
                ],
                2 => [
                    'french',
                    'Français',
                    'link' => 'https://el0h.com/fra'
                ],
                3 => [
                    'fulani',
                    'Fuláni',
                    'link' => 'https://el0h.com/fuv/'
                ],
                4 => [
                    'hausa',
                    'ˈhaʊsə',
                    'link' => 'https://el0h.com/hau'
                ],
                5 => [
                    'somali',
                    'Somaali'
                ],
                6 => [
                    'wolof',
                    'Wolof',
                    'link' => 'https://el0h.com/wol/'
                ],
            ]            
        ],
        // Wolof
        'https://el0h.com/wol/' => [
            'lang' => 'Wolof',
            'languages' => [
                0 => [
                    'bambara',
                    'Bamanankan',
                    'link' => 'https://el0h.com/bam/'
                ],
                1 => [
                    'english',
                    'English',
                    'link' => 'https://el0h.com'
                ],
                2 => [
                    'french',
                    'Français',
                    'link' => 'https://el0h.com/fra'
                ],
                3 => [
                    'fulani',
                    'Fuláni',
                    'link' => 'https://el0h.com/fuv/'
                ],
                4 => [
                    'hausa',
                    'ˈhaʊsə',
                    'link' => 'https://el0h.com/hau'
                ],
                5 => [
                    'somali',
                    'Somaali',
                    'link' => 'https://el0h.com/som'
                ],
                6 => [
                    'wolof',
                    'Wolof'
                ],
            ]            
        ],
    ];

    $lang = $lang_arr[ $_SERVER[ 'SCRIPT_URI' ] ][ 'lang' ];

    $isset = false;
    $links = '';
    foreach( $lang_arr[ $_SERVER[ 'SCRIPT_URI' ] ][ 'languages' ] as $link )
    {
        $isset = true;
        
        if( isset( $link[ 'link' ] ) )
            $links .= '<a href="' . $link[ 'link' ] . '">' . $link[ 1 ] . '</a>';
        else $links .= '<a href="javascript:void(0);" class="active">' . $link[ 1 ] . '</a>';
    }
    
    if( $isset )
    {
    ?>
    <div class="dropdown">
        <div class="dropbtn"><b><?php echo $lang; ?></b> <i class="arrow-down"></i></div>
    
        <?php /*<div class="triangle"></div>*/ ?>
        <div class="dropdown-content">
            <?php echo $links; ?>
        </div>
    </div>
<?php
    }
}
?>