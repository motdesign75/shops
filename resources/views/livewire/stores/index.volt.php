<?php

use function Livewire\Volt\{component, view};

// ✅ Volt-Komponente registrieren
component('stores.index');

?>

<div class="p-6 space-y-4">
    <h1 class="text-2xl font-bold text-gray-800">📦 Willkommen in der Store-Übersicht!</h1>

    <p class="text-gray-600">
        Hier siehst du künftig alle Stores, die deinem Benutzerkonto zugeordnet sind. Diese Komponente wird mit Laravel Volt gerendert.
    </p>

    <!-- Beispielinhalt -->
    <div class="bg-white shadow rounded p-4">
        <p class="text-sm text-gray-500">🔧 Diese Ansicht ist aktuell statisch – hier können später Tabellen, Filter oder Bearbeitungsoptionen ergänzt werden.</p>
    </div>
</div>
