{{-- Requirement #3: Interactive Folder Modal displaying Project Photos & Descriptions --}}
<div
    class="fl-modal"
    id="flFolderModal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="flModalTitle"
    aria-hidden="true"
>
    <div class="fl-modal__backdrop" data-modal-close></div>

    <div class="fl-modal__dialog">
        <header class="fl-modal__header">
            <div>
                <p class="fl-modal__eyebrow">04 &middot; Folder Showcase</p>
                <h3 class="fl-modal__title" id="flModalTitle">Folder</h3>
                <p class="fl-modal__subtitle" id="flModalSubtitle"></p>
            </div>

            <button type="button" class="fl-modal__close" data-modal-close aria-label="Close folder modal">
                &times;
            </button>
        </header>

        {{-- Folder Switcher Tabs --}}
        <div class="fl-modal__tabs" id="flModalFolderTabs" role="tablist" aria-label="Switch project folder"></div>

        {{-- Dynamic Project Cards Grid rendered by florence.js --}}
        <div class="fl-modal__body" id="flModalBody"></div>
    </div>
</div>
