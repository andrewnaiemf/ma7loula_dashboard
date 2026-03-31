<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        @spladeHead
        @vite('resources/js/app.js')
        <style>
                 .qa-pair div{
            width:95%;
            }

        </style>
    </head>
    <body class="font-sans antialiased">
        @splade
    </body>

    <script>
    function showNextPair() {
        const pairs = document.querySelectorAll('.qa-pair');
        for (let i = 0; i < pairs.length; i++) {
            if (pairs[i].style.display === 'none') {
                pairs[i].style.display = 'flex';

                // إذا لم يبقَ المزيد نخفي الزر
                const anyHidden = Array.from(pairs).some(p => p.style.display === 'none');
                if (!anyHidden) {
                    document.getElementById("add-question").style.display = "none";
                }

                break;
            }
        }
    }

    // إخفاء الزر من البداية إذا كانت كل الحقول ظاهرة
    window.onload = function() {
        const pairs = document.querySelectorAll('.qa-pair');
        const anyHidden = Array.from(pairs).some(p => p.style.display === 'none');
        if (!anyHidden) {
            document.getElementById("add-question").style.display = "none";
        }
    };
</script>
</html>
