{{-- Prüfstatus-Hinweis: nur in der normalen Seitenansicht (nicht Export, Revision, Startseite) --}}
@if(isset($page) && \Illuminate\Support\Facades\Route::currentRouteAction() === 'BookStack\Entities\Controllers\PageController@show' && pruefstatus_gilt_fuer($page))
    @php
        $pruefStatus = pruefstatus_lesen($page);
        $pruefDarf = pruefstatus_ist_pruefer(user());
        $pruefSucheUrl = url('/search?term=' . urlencode('[' . PRUEFSTATUS_TAG . '=' . PRUEFSTATUS_OFFEN . ']'));
        $pruefFehlerUrl = pruefstatus_fehler_mailto($page);
    @endphp

    {{-- Farben kommen aus den BookStack-Variablen und passen sich damit hellem und dunklem Modus an --}}
    <style>
        .pruefstatus-box {
            --pruef-farbe: var(--color-warning);
            display: flex; flex-wrap: wrap; align-items: center; gap: .5rem 1rem;
            margin-bottom: 1.5rem; padding: .6rem .9rem;
            border: 1px solid color-mix(in srgb, var(--pruef-farbe) 28%, transparent);
            border-inline-start: 3px solid var(--pruef-farbe);
            border-radius: 4px;
            background: color-mix(in srgb, var(--pruef-farbe) 8%, transparent);
            font-size: .9em; line-height: 1.45;
        }
        .pruefstatus-box.ist-geprueft { --pruef-farbe: var(--color-positive); }
        .pruefstatus-box .pruefstatus-text { flex: 1 1 16rem; display: flex; gap: .55rem; align-items: flex-start; }
        .pruefstatus-box .pruefstatus-text svg { flex: none; width: 1.15em; height: 1.15em; margin-top: .12em; fill: var(--pruef-farbe); }
        .pruefstatus-box .pruefstatus-text strong { color: var(--pruef-farbe); font-weight: 600; }
        .pruefstatus-box .pruefstatus-aktionen { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; }
        .pruefstatus-box form { margin: 0; }
        .page-content .pruefstatus-box a.pruefstatus-link { color: inherit; opacity: .75; font-size: .92em; text-decoration: underline; }
        .page-content .pruefstatus-box a.pruefstatus-link:hover { opacity: 1; }
        .page-content .pruefstatus-box .pruefstatus-btn {
            display: inline-block; margin: 0; padding: .3em .85em;
            font: inherit; font-size: .92em; line-height: 1.4; color: inherit; text-decoration: none; cursor: pointer;
            background: transparent;
            border: 1px solid color-mix(in srgb, var(--pruef-farbe) 45%, transparent);
            border-radius: 4px;
        }
        .page-content .pruefstatus-box .pruefstatus-btn:hover { background: color-mix(in srgb, var(--pruef-farbe) 15%, transparent); }
        .page-content .pruefstatus-box .pruefstatus-btn.ist-haupt {
            font-weight: 600;
            background: color-mix(in srgb, var(--pruef-farbe) 22%, transparent);
            border-color: var(--pruef-farbe);
        }
        .page-content .pruefstatus-box .pruefstatus-btn.ist-haupt:hover { background: color-mix(in srgb, var(--pruef-farbe) 32%, transparent); }
    </style>

    @if($pruefStatus === PRUEFSTATUS_OK)
        <div class="pruefstatus-box ist-geprueft">
            <span class="pruefstatus-text">
                @icon('check-circle')
                <span>
                    <strong>Geprüft</strong>
                    @if(pruefstatus_tag_wert($page, PRUEFSTATUS_TAG_VON))
                        von {{ pruefstatus_tag_wert($page, PRUEFSTATUS_TAG_VON) }}
                        am {{ pruefstatus_tag_wert($page, PRUEFSTATUS_TAG_AM) }}
                    @endif
                </span>
            </span>
            <span class="pruefstatus-aktionen print-hidden">
                @if($pruefFehlerUrl)
                    <a href="{{ $pruefFehlerUrl }}" class="pruefstatus-btn" title="Fehler in diesem Artikel per E-Mail melden">Fehler?</a>
                @endif
                @if($pruefDarf)
                    <form action="{{ url('/pruefstatus/' . $page->id . '/zuruecksetzen') }}" method="POST">
                        {!! csrf_field() !!}
                        <button type="submit" class="pruefstatus-btn">Prüfung zurücksetzen</button>
                    </form>
                @endif
            </span>
        </div>
    @elseif($pruefStatus === PRUEFSTATUS_OFFEN)
        <div class="pruefstatus-box ist-offen">
            <span class="pruefstatus-text">
                @icon('warning')
                <span><strong>Nicht geprüft</strong> – dieser Artikel wurde noch nicht von einer prüfenden Person freigegeben.</span>
            </span>
            <span class="pruefstatus-aktionen print-hidden">
                @if($pruefDarf)
                    <a href="{{ $pruefSucheUrl }}" class="pruefstatus-link">Alle ungeprüften</a>
                @endif
                @if($pruefFehlerUrl)
                    <a href="{{ $pruefFehlerUrl }}" class="pruefstatus-btn" title="Fehler in diesem Artikel per E-Mail melden">Fehler?</a>
                @endif
                @if($pruefDarf)
                    <form action="{{ url('/pruefstatus/' . $page->id . '/freigeben') }}" method="POST">
                        {!! csrf_field() !!}
                        <button type="submit" class="pruefstatus-btn ist-haupt">Als geprüft markieren</button>
                    </form>
                @endif
            </span>
        </div>
    @endif
@endif
