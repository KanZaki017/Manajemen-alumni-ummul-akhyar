<?php
$file = 'resources/views/dashboard.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    // Fix keyframes to include opacity and make them faster
    $oldKeyframes = <<<CSS
        @keyframes fadeUp {
            from { transform: translateY(15px); }
            to { transform: translateY(0); }
        }
        
        @keyframes fadeUpMobile {
            from { transform: translateY(10px); }
            to { transform: translateY(0); }
        }
CSS;
    $newKeyframes = <<<CSS
        @keyframes fadeUp {
            from { transform: translateY(15px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        @keyframes fadeUpMobile {
            from { transform: translateY(10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
CSS;
    $c = str_replace($oldKeyframes, $newKeyframes, $c);
    
    // Fix dashboard-card animation speed and initial opacity
    $oldCard = <<<CSS
        .dashboard-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            animation: fadeUp 0.5s ease-out forwards;
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }
CSS;
    $newCard = <<<CSS
        .dashboard-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            opacity: 0;
            animation: fadeUp 0.3s ease-out forwards;
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }
CSS;
    $c = str_replace($oldCard, $newCard, $c);
    
    // Fix mobile responsive animation speeds
    $oldMobileDelays = <<<CSS
            /* Responsive animations override */
            .mobile-delay-0 { animation: fadeUpMobile 0.5s ease-out forwards; animation-delay: 0s; }
            .mobile-delay-1 { animation: fadeUpMobile 0.5s ease-out forwards; animation-delay: 0.1s; }
            .mobile-delay-2 { animation: fadeUpMobile 0.5s ease-out forwards; animation-delay: 0.2s; }
            .mobile-delay-3 { animation: fadeUpMobile 0.5s ease-out forwards; animation-delay: 0.3s; }
            .mobile-delay-4 { animation: fadeUpMobile 0.5s ease-out forwards; animation-delay: 0.4s; }
CSS;
    $newMobileDelays = <<<CSS
            /* Responsive animations override */
            .mobile-delay-0 { animation: fadeUpMobile 0.3s ease-out forwards; animation-delay: 0s; }
            .mobile-delay-1 { animation: fadeUpMobile 0.3s ease-out forwards; animation-delay: 0.1s; }
            .mobile-delay-2 { animation: fadeUpMobile 0.3s ease-out forwards; animation-delay: 0.2s; }
            .mobile-delay-3 { animation: fadeUpMobile 0.3s ease-out forwards; animation-delay: 0.3s; }
            .mobile-delay-4 { animation: fadeUpMobile 0.3s ease-out forwards; animation-delay: 0.4s; }
CSS;
    $c = str_replace($oldMobileDelays, $newMobileDelays, $c);
    
    file_put_contents($file, $c);
}
echo "Dashboard animations fixed.\n";
?>
