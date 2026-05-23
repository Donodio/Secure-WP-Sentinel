/**
 * SecureWP Sentinel Admin JavaScript
 *
 * All data flows through /wp-json/securewp/v1/
 *
 * @package SecureWP\Sentinel
 */

(function( $ ) {
    'use strict';

    /* ──────────────────────────────────────────────
     * REST API client wrapper
     * ────────────────────────────────────────────── */
    var API = {
        baseUrl: '',
        nonce: '',

        init: function() {
            if ( typeof securewpSentinel !== 'undefined' ) {
                this.baseUrl = securewpSentinel.rest_url;
                this.nonce   = securewpSentinel.nonce;
            }
        },

        get: function( endpoint, params ) {
            return $.ajax({
                url:      this.baseUrl + endpoint,
                method:   'GET',
                data:     params || {},
                beforeSend: function( xhr ) {
                    xhr.setRequestHeader( 'X-WP-Nonce', API.nonce );
                }
            });
        },

        post: function( endpoint, data ) {
            return $.ajax({
                url:         this.baseUrl + endpoint,
                method:      'POST',
                contentType: 'application/json',
                data:        JSON.stringify( data || {} ),
                beforeSend: function( xhr ) {
                    xhr.setRequestHeader( 'X-WP-Nonce', API.nonce );
                }
            });
        },

        del: function( endpoint ) {
            return $.ajax({
                url:    this.baseUrl + endpoint,
                method: 'DELETE',
                beforeSend: function( xhr ) {
                    xhr.setRequestHeader( 'X-WP-Nonce', API.nonce );
                }
            });
        }
    };

    /* ──────────────────────────────────────────────
     * Spinner HTML helper
     * ────────────────────────────────────────────── */
    var SPIN = '<span class="material-symbols-outlined" style="font-size:16px;animation:spin 1s linear infinite;">progress_activity</span>';

    /* ──────────────────────────────────────────────
     * Main application controller
     * ────────────────────────────────────────────── */
    var SecureWP = {

        scanning: false,

        init: function() {
            API.init();
            this.createToastContainer();
            this.bindEvents();
            this.initPluginsFilters();

            // ── Defer non-critical UI init to after first paint ──
            var self = this;
            requestAnimationFrame( function() {
                self.initDashboardGraphToggle();
                self.loadDashboardEvents();
                self.fixPlaceholderVisibility();
            });

            // Only attach checkout listeners when the form actually exists.
            if ( document.getElementById( 'swp-card-number' ) ) {
                this.initCheckoutValidation();
            }
        },

        /* ══════════════════════════════════════════
         * EVENT BINDING
         * ══════════════════════════════════════════ */
        bindEvents: function() {
            var self = this;

            // ── Scan triggers ──
            $( document ).on( 'click', '#btn-scan-main, .swp-scan-trigger', function( e ) {
                e.preventDefault();
                self.runScan();
            });

            // ── Patch / Update single plugin ──
            $( document ).on( 'click', '.btn-patch-plugin', function( e ) {
                e.preventDefault();
                var pluginFile = $( this ).data( 'plugin-file' );
                if ( pluginFile ) {
                    self.patchPlugin( pluginFile, $( this ) );
                }
            });

            // ── Dashboard: Patch All Criticals ──
            $( document ).on( 'click', '#btn-patch-criticals', function( e ) {
                e.preventDefault();
                self.bulkPatch( 'critical', $( this ) );
            });

            // ── Dashboard: Clear All Events ──
            $( document ).on( 'click', '#btn-clear-events', function( e ) {
                e.preventDefault();
                self.clearEvents( $( this ) );
            });

            // ── Plugins: Export Report ──
            $( document ).on( 'click', '#btn-export-report', function( e ) {
                e.preventDefault();
                self.exportReport( $( this ) );
            });

            // ── Plugins: Flash Patch All ──
            $( document ).on( 'click', '#btn-flash-patch-all', function( e ) {
                e.preventDefault();
                self.bulkPatch( 'all', $( this ) );
            });

            // ── Plugins: Kill Plugin Process ──
            $( document ).on( 'click', '#btn-kill-plugin', function( e ) {
                e.preventDefault();
                var file = $( this ).data( 'plugin-file' );
                if ( file ) {
                    self.deactivatePlugin( file, $( this ) );
                }
            });

            // ── Plugins: Run Optimization Engine ──
            $( document ).on( 'click', '#btn-run-optimization', function( e ) {
                e.preventDefault();
                var $btn = $( this );
                var origHtml = $btn.html();
                $btn.prop( 'disabled', true ).html( SPIN + ' <span>Analyzing plugins...</span>' );
                self.showToast( 'Optimization engine started — running full fleet scan...', 'info' );
                API.get( 'scan' ).done( function( data ) {
                    self.showToast(
                        'Optimization complete! ' + ( data.total_plugins || 0 ) + ' plugins analyzed, ' +
                        ( data.vulnerable_plugins || 0 ) + ' risks found, ' +
                        ( data.outdated_plugins || 0 ) + ' updates available.',
                        data.vulnerable_plugins > 0 ? 'warning' : 'success'
                    );
                    self.updateDashboardStats( data );
                    self.loadDashboardEvents(); // Force event feed reset
                }).fail( function( xhr ) {
                    var msg = 'Optimization failed.';
                    if ( xhr.responseJSON && xhr.responseJSON.message ) msg = xhr.responseJSON.message;
                    self.showToast( msg, 'error' );
                }).always( function() {
                    $btn.prop( 'disabled', false ).html( origHtml );
                });
            });

            // ── Vulnerabilities: AJAX Auto-Patch ──
            $( document ).on( 'click', '.swp-ajax-patch', function( e ) {
                e.preventDefault();
                var file = $( this ).data( 'plugin-file' );
                if ( file ) {
                    self.patchPluginInline( file, $( this ) );
                }
            });

            // ── Vulnerabilities: AJAX Update Plugin ──
            $( document ).on( 'click', '.swp-ajax-update', function( e ) {
                e.preventDefault();
                var file = $( this ).data( 'plugin-file' );
                if ( file ) {
                    self.patchPluginInline( file, $( this ) );
                }
            });

            // ── Vulnerabilities: AJAX Deactivate Plugin ──
            $( document ).on( 'click', '.swp-ajax-deactivate', function( e ) {
                e.preventDefault();
                var file = $( this ).data( 'plugin-file' );
                if ( file ) {
                    self.deactivatePlugin( file, $( this ) );
                }
            });

            // ── Save Settings ──
            $( document ).on( 'click', '#btn-save-settings', function( e ) {
                e.preventDefault();
                self.saveSettings();
            });

            // ── API key visibility toggle ──
            $( document ).on( 'click', '#btn-toggle-api-key', function( e ) {
                e.preventDefault();
                var $input = $( '#swp_api_key' );
                var $icon  = $( this ).find( '.material-symbols-outlined' );
                if ( $input.attr( 'type' ) === 'password' ) {
                    $input.attr( 'type', 'text' );
                    $icon.text( 'visibility_off' );
                } else {
                    $input.attr( 'type', 'password' );
                    $icon.text( 'visibility' );
                }
            });

            // ── Payment Environment Toggle ──
            $( document ).on( 'click', '.swp-env-toggle', function( e ) {
                e.preventDefault();
                var env = $( this ).data( 'env' );
                $( '#swp_payment_env' ).val( env );
                $( '.swp-env-toggle' ).removeClass( 'bg-primary bg-error text-on-primary shadow-lg' ).addClass( 'text-on-surface-variant hover:text-on-surface' );
                if ( env === 'live' ) {
                    $( this ).addClass( 'bg-error text-on-primary shadow-lg' ).removeClass( 'text-on-surface-variant hover:text-on-surface' );
                } else {
                    $( this ).addClass( 'bg-primary text-on-primary shadow-lg' ).removeClass( 'text-on-surface-variant hover:text-on-surface' );
                }
            });

            // ── Auto-patch toggle (instant save with visual feedback) ──
            $( document ).on( 'change', '#swp-auto-patch-toggle', function() {
                var $toggle = $( this );
                var enabled = $toggle.is( ':checked' );
                var $track = $toggle.siblings( 'div' );
                var $knob = $track.find( 'div' );

                // Visual feedback immediately
                if ( enabled ) {
                    $track.removeClass( 'bg-surface-container-highest' ).addClass( 'bg-tertiary' ).css( 'box-shadow', '0 0 12px rgba(78,222,163,0.4)' );
                    $knob.removeClass( 'bg-slate-400' ).addClass( 'bg-white translate-x-7' );
                } else {
                    $track.addClass( 'bg-surface-container-highest' ).removeClass( 'bg-tertiary' ).css( 'box-shadow', '' );
                    $knob.addClass( 'bg-slate-400' ).removeClass( 'bg-white translate-x-7' );
                }

                API.post( 'settings', { auto_patch_enabled: enabled } ).done( function() {
                    self.showToast( enabled ? 'Auto-patch enabled.' : 'Auto-patch disabled.', 'success' );
                }).fail( function() {
                    // Revert visual state on failure
                    $toggle.prop( 'checked', ! enabled );
                    if ( ! enabled ) {
                        $track.removeClass( 'bg-surface-container-highest' ).addClass( 'bg-tertiary' ).css( 'box-shadow', '0 0 12px rgba(78,222,163,0.4)' );
                        $knob.removeClass( 'bg-slate-400' ).addClass( 'bg-white translate-x-7' );
                    } else {
                        $track.addClass( 'bg-surface-container-highest' ).removeClass( 'bg-tertiary' ).css( 'box-shadow', '' );
                        $knob.addClass( 'bg-slate-400' ).removeClass( 'bg-white translate-x-7' );
                    }
                    self.showToast( 'Failed to update auto-patch setting.', 'error' );
                });
            });

            // ── Auto-patch page: Export Log ──
            $( document ).on( 'click', '#btn-export-log', function( e ) {
                e.preventDefault();
                self.exportLog( $( this ) );
            });

            // ── Auto-patch page: Clear Finished ──
            $( document ).on( 'click', '#btn-clear-finished', function( e ) {
                e.preventDefault();
                self.clearFinishedPatches( $( this ) );
            });

            // ── Auto-patch page: View Threat Log ──
            $( document ).on( 'click', '#btn-view-threat-log', function( e ) {
                e.preventDefault();
                window.location.href = securewpSentinel.admin_url + '?page=securewp-sentinel&screen=analytics';
            });

            // ── Auto-patch page: Integrity check toggles ──
            $( document ).on( 'change', '#swp-backup-enabled, #swp-scan-enabled', function() {
                var $cb = $( this );
                var enabled = $cb.is( ':checked' );
                var setting = $cb.attr( 'id' ) === 'swp-backup-enabled' ? 'backup_before_patch' : 'post_patch_scan';
                var data = {};
                data[ setting ] = enabled;

                API.post( 'settings', data ).done( function() {
                    self.showToast( ( enabled ? 'Enabled: ' : 'Disabled: ' ) + ( setting === 'backup_before_patch' ? 'Backup before patch' : 'Post-patch scan' ), 'success' );
                }).fail( function() {
                    $cb.prop( 'checked', ! enabled );
                    self.showToast( 'Failed to save setting.', 'error' );
                });
            });

            // ── Auto-patch page: Severity mode (radio-style checkboxes) ──
            $( document ).on( 'change', '#swp-critical-only, #swp-all-vulns', function() {
                var id = $( this ).attr( 'id' );
                var mode = 'manual';

                if ( id === 'swp-critical-only' && $( this ).is( ':checked' ) ) {
                    mode = 'critical_only';
                    $( '#swp-all-vulns' ).prop( 'checked', false );
                } else if ( id === 'swp-all-vulns' && $( this ).is( ':checked' ) ) {
                    mode = 'all';
                    $( '#swp-critical-only' ).prop( 'checked', false );
                }

                API.post( 'settings', { patch_severity_mode: mode } ).done( function() {
                    var labels = { critical_only: 'Critical Only', all: 'All Vulnerabilities', manual: 'Manual' };
                    self.showToast( 'Severity mode: ' + ( labels[ mode ] || mode ), 'success' );
                }).fail( function() {
                    self.showToast( 'Failed to save severity mode.', 'error' );
                });
            });

            // ── Auto-patch page: Rollback ──
            $( document ).on( 'click', '.swp-rollback-btn', function( e ) {
                e.preventDefault();
                var $btn = $( this );
                var file = $btn.data( 'plugin-file' );
                var ver  = $btn.data( 'version' );
                if ( ! file || ! ver ) return;

                var origHtml = $btn.html();
                $btn.addClass( 'opacity-60 pointer-events-none' ).html( SPIN + ' <span>Rolling back...</span>' );

                API.post( 'patch/rollback', { plugin_file: file, version: ver } ).done( function( data ) {
                    self.showToast( data.message || 'Rollback complete.', 'success' );
                    setTimeout( function() { window.location.reload(); }, 1200 );
                }).fail( function( xhr ) {
                    var msg = 'Rollback failed.';
                    if ( xhr.responseJSON && xhr.responseJSON.message ) msg = xhr.responseJSON.message;
                    self.showToast( msg, 'error' );
                    $btn.removeClass( 'opacity-60 pointer-events-none' ).html( origHtml );
                });
            });

            // ── Auto-patch page: Retry (reuses patch endpoint) ──
            $( document ).on( 'click', '.swp-retry-btn', function( e ) {
                e.preventDefault();
                var $btn = $( this );
                var file = $btn.data( 'plugin-file' );
                if ( ! file ) return;

                var origHtml = $btn.html();
                $btn.addClass( 'opacity-60 pointer-events-none' ).html( SPIN + ' <span>Retrying...</span>' );

                API.post( 'patch', { plugin_file: file } ).done( function( data ) {
                    self.showToast( data.message || 'Patch applied.', 'success' );
                    setTimeout( function() { window.location.reload(); }, 1200 );
                }).fail( function( xhr ) {
                    var msg = 'Retry failed.';
                    if ( xhr.responseJSON && xhr.responseJSON.message ) msg = xhr.responseJSON.message;
                    self.showToast( msg, 'error' );
                    $btn.removeClass( 'opacity-60 pointer-events-none' ).html( origHtml );
                });
            });

            // ── Auto-patch page: Patch queue pagination ──
            $( document ).on( 'click', '[data-patch-page]', function( e ) {
                e.preventDefault();
                var page = parseInt( $( this ).data( 'patch-page' ), 10 );
                if ( isNaN( page ) || page < 1 ) return;
                self.patchQueuePage( page );
            });
        },

        /* ══════════════════════════════════════════
         * SCAN
         * ══════════════════════════════════════════ */
        runScan: function() {
            if ( this.scanning ) return;
            this.scanning = true;

            var self = this;
            var $btn = $( '#btn-scan-main' );
            var $headerBtn = $( '.swp-scan-trigger' );
            var origBtnHtml = $btn.length ? $btn.html() : '';
            var origHeaderHtml = $headerBtn.length ? $headerBtn.html() : '';

            var spinHtml = SPIN + ' <span>Scanning...</span>';
            if ( $btn.length ) $btn.prop( 'disabled', true ).html( spinHtml );
            if ( $headerBtn.length ) $headerBtn.prop( 'disabled', true ).css( 'opacity', '0.6' );

            self.showToast( 'Scan started \u2014 checking all plugins...', 'info' );

            API.get( 'scan' ).done( function( data ) {
                self.showToast(
                    'Scan complete! ' + ( data.total_plugins || 0 ) + ' plugins scanned, ' +
                    ( data.vulnerable_plugins || 0 ) + ' vulnerabilities found.',
                    data.vulnerable_plugins > 0 ? 'warning' : 'success'
                );
                self.updateDashboardStats( data );
                self.loadDashboardEvents(); // Refresh feed without reload
            }).fail( function( xhr ) {
                var msg = 'Scan failed.';
                if ( xhr.responseJSON && xhr.responseJSON.message ) msg = xhr.responseJSON.message;
                self.showToast( msg, 'error' );
            }).always( function() {
                self.scanning = false;
                if ( $btn.length ) $btn.prop( 'disabled', false ).html( origBtnHtml );
                if ( $headerBtn.length ) $headerBtn.prop( 'disabled', false ).css( 'opacity', '' );
            });
        },

        /* ══════════════════════════════════════════
         * DASHBOARD STATS
         * ══════════════════════════════════════════ */
        updateDashboardStats: function( data ) {
            if ( ! data ) return;
            var pad = function( n ) { return ( n < 10 ? '0' : '' ) + n; };
            $( '#stat-plugins' ).text( pad( data.total_plugins || 0 ) );
            $( '#stat-vulns' ).text( pad( data.vulnerable_plugins || 0 ) );
            if ( data.last_scan_label ) $( '#stat-last-scan' ).text( data.last_scan_label );
            if ( typeof data.security_score !== 'undefined' ) $( '#stat-score' ).text( data.security_score );
        },

        /* ══════════════════════════════════════════
         * DASHBOARD GRAPH TOGGLE (7d / 30d)
         * ══════════════════════════════════════════ */
        initDashboardGraphToggle: function() {
            $( document ).on( 'click', '[data-graph-range]', function() {
                var range = $( this ).data( 'graph-range' );
                var $btns = $( '[data-graph-range]' );
                $btns.removeClass( 'bg-surface-container-highest text-primary' )
                     .addClass( 'text-slate-500' );
                $( this ).addClass( 'bg-surface-container-highest text-primary' )
                         .removeClass( 'text-slate-500' );

                var $bars = $( '#swp-graph-bars' );
                if ( ! $bars.length ) return;

                // Generate different bar heights for 7d vs 30d
                var heights7  = [40,35,50,80,95,90,100,45,30,40];
                var heights30 = [30,45,25,60,40,55,70,35,80,50,65,45,90,75,40,55,30,85,60,45,70,35,50,95,55,40,65,80,45,60];
                var heights = ( range === '30' ) ? heights30 : heights7;
                var isError  = function( h ) { return h > 80; };

                var html = '';
                for ( var i = 0; i < heights.length; i++ ) {
                    var cls = isError( heights[i] ) ? 'bg-error/40 hover:bg-error' : 'bg-primary/20 hover:bg-primary';
                    html += '<div class="flex-1 ' + cls + ' transition-colors rounded-t-sm" style="height:' + heights[i] + '%"></div>';
                }
                $bars.html( html );
            });
        },

        /* ══════════════════════════════════════════
         * DASHBOARD EVENTS FEED (real-time)
         * ══════════════════════════════════════════ */
        loadDashboardEvents: function() {
            var $feed = $( '#swp-events-feed' );
            if ( ! $feed.length ) return;

            API.get( 'events' ).done( function( events ) {
                if ( ! events || ! events.length ) return;

                var levelColors = {
                    error:   'bg-error',
                    warning: 'bg-amber-400',
                    success: 'bg-tertiary',
                    info:    'bg-secondary'
                };

                var html = '';
                var max = Math.min( events.length, 10 );
                for ( var i = 0; i < max; i++ ) {
                    var ev = events[i];
                    var color = levelColors[ ev.level ] || levelColors.info;
                    var ago = ev.time || '';
                    html += '<div class="flex gap-4 p-4 rounded-lg bg-surface-container-highest/20 hover:bg-surface-container-highest/40 transition-all">';
                    html += '<div class="w-1 ' + color + ' rounded-full"></div>';
                    html += '<div class="flex-1"><div class="flex justify-between items-start mb-1">';
                    html += '<h4 class="text-sm font-bold text-on-surface">' + SecureWP.escHtml( ev.type.replace( /_/g, ' ' ).replace( /\b\w/g, function(c){ return c.toUpperCase(); } ) ) + '</h4>';
                    html += '<span class="text-[10px] text-slate-500 font-bold uppercase">' + SecureWP.escHtml( ago ) + '</span>';
                    html += '</div><p class="text-xs text-on-surface-variant line-clamp-1">' + SecureWP.escHtml( ev.message ) + '</p>';
                    html += '</div></div>';
                }
                $feed.html( html );
            });
        },

        /* ══════════════════════════════════════════
         * CLEAR EVENTS
         * ══════════════════════════════════════════ */
        clearEvents: function( $btn ) {
            var self = this;
            var origHtml = $btn.html();
            
            // Immediate UI feedback (Optimistic)
            var $feed = $( '#swp-events-feed' );
            $feed.html( '<div class="text-center py-8 text-slate-500 text-sm">No events yet. Run a scan to generate events.</div>' );
            this.showToast( 'All events cleared.', 'success' );

            // Fire and forget
            API.del( 'events' );
        },

        /* ══════════════════════════════════════════
         * BULK PATCH
         * ══════════════════════════════════════════ */
        bulkPatch: function( severity, $btn ) {
            var self = this;
            var origHtml = $btn.html();
            $btn.prop( 'disabled', true ).html( SPIN + ' <span>Gathering targets...</span>' );

            self.showToast( 'Identifying plugins to patch...', 'info' );

            // Step 1: Get the list of plugins that need patching from last scan data.
            API.get( 'plugins' ).done( function( plugins ) {
                if ( ! plugins || ! plugins.length ) {
                    self.showToast( 'No plugins found. Run a scan first.', 'info' );
                    $btn.prop( 'disabled', false ).html( origHtml );
                    return;
                }

                // Filter to patchable plugins.
                var targets = [];
                for ( var i = 0; i < plugins.length; i++ ) {
                    var p = plugins[i];
                    if ( ! p.has_update ) continue;
                    if ( severity === 'critical' ) {
                        var risk = ( p.vulnerabilities && p.vulnerabilities.max_severity ) ? p.vulnerabilities.max_severity : ( p.risk_level || 'none' );
                        if ( risk !== 'critical' && risk !== 'high' ) continue;
                    }
                    targets.push( p );
                }

                if ( targets.length === 0 ) {
                    self.showToast( 'No plugins require patching.', 'success' );
                    $btn.prop( 'disabled', false ).html( origHtml );
                    return;
                }

                // Step 2: Patch one-by-one with progress indicator.
                var patched = 0;
                var failed  = 0;
                var total   = targets.length;

                function patchNext( idx ) {
                    if ( idx >= total ) {
                        // All done.
                        var msg = patched + ' of ' + total + ' plugins patched successfully';
                        if ( failed > 0 ) msg += ' (' + failed + ' failed)';
                        self.showToast( msg + '.', failed > 0 ? 'warning' : 'success' );
                        $btn.prop( 'disabled', false ).html( origHtml );
                        
                        // Refresh the UI context without reload
                        if ( window.location.search.indexOf( 'screen=plugins' ) !== -1 ) {
                            self.initPluginsFilters(); // Re-apply plugin list filters
                        } else if ( window.location.search.indexOf( 'screen=dashboard' ) !== -1 ) {
                            self.runScan(); // Trigger a scan to refresh status
                        }
                        return;
                    }

                    var t = targets[ idx ];
                    $btn.html( SPIN + ' <span>Patching ' + ( idx + 1 ) + '/' + total + ': ' + self.escHtml( t.name ) + '</span>' );

                    API.post( 'patch', { plugin_file: t.file } ).done( function() {
                        patched++;
                        self.showToast( t.name + ' updated (' + ( idx + 1 ) + '/' + total + ')', 'success' );
                    }).fail( function() {
                        failed++;
                        self.showToast( t.name + ' failed to update.', 'error' );
                    }).always( function() {
                        patchNext( idx + 1 );
                    });
                }

                patchNext( 0 );

            }).fail( function() {
                self.showToast( 'Failed to get plugin list.', 'error' );
                $btn.prop( 'disabled', false ).html( origHtml );
            });
        },

        /* ══════════════════════════════════════════
         * EXPORT REPORT
         * ══════════════════════════════════════════ */
        exportReport: function( $btn ) {
            var self = this;
            var origHtml = $btn.html();
            $btn.prop( 'disabled', true ).html( SPIN + ' <span>Exporting...</span>' );

            API.get( 'plugins/export' ).done( function( data ) {
                var json = JSON.stringify( data, null, 2 );
                var blob = new Blob( [ json ], { type: 'application/json' } );
                var url = URL.createObjectURL( blob );
                var a = document.createElement( 'a' );
                a.href = url;
                a.download = 'securewp-sentinel-report-' + new Date().toISOString().slice(0,10) + '.json';
                document.body.appendChild( a );
                a.click();
                document.body.removeChild( a );
                URL.revokeObjectURL( url );
                self.showToast( 'Report exported successfully.', 'success' );
            }).fail( function() {
                self.showToast( 'Export failed.', 'error' );
            }).always( function() {
                $btn.prop( 'disabled', false ).html( origHtml );
            });
        },

        /* ══════════════════════════════════════════
         * EXPORT LOG (auto-patch page)
         * ══════════════════════════════════════════ */
        exportLog: function( $btn ) {
            var self = this;
            var origHtml = $btn.html();
            $btn.prop( 'disabled', true ).html( SPIN + ' <span>Exporting...</span>' );

            // Get events and format as text log
            API.get( 'events' ).done( function( events ) {
                var logText = 'SecureWP Sentinel - Patch Log Export\n';
                logText += 'Generated: ' + new Date().toISOString() + '\n';
                logText += '========================================\n\n';

                if ( events && events.length ) {
                    events.forEach( function( ev ) {
                        logText += '[' + ( ev.time || 'Unknown' ) + '] [' + ( ev.level || 'info' ).toUpperCase() + '] ' + ( ev.type || 'event' ) + ': ' + ( ev.message || '' ) + '\n';
                    });
                } else {
                    logText += 'No events found.\n';
                }

                var blob = new Blob( [ logText ], { type: 'text/plain' } );
                var url = URL.createObjectURL( blob );
                var a = document.createElement( 'a' );
                a.href = url;
                a.download = 'securewp-sentinel-patch-log-' + new Date().toISOString().slice(0,10) + '.txt';
                document.body.appendChild( a );
                a.click();
                document.body.removeChild( a );
                URL.revokeObjectURL( url );
                self.showToast( 'Log exported successfully.', 'success' );
            }).fail( function() {
                self.showToast( 'Failed to export log.', 'error' );
            }).always( function() {
                $btn.prop( 'disabled', false ).html( origHtml );
            });
        },

        /* ══════════════════════════════════════════
         * CLEAR FINISHED PATCHES (auto-patch page)
         * ══════════════════════════════════════════ */
        clearFinishedPatches: function( $btn ) {
            var self = this;
            var origHtml = $btn.html();
            $btn.prop( 'disabled', true ).html( SPIN + ' <span>Clearing...</span>' );

            API.del( 'patch-history' ).done( function( data ) {
                var cleared = data.cleared || 0;
                if ( cleared > 0 ) {
                    self.showToast( cleared + ' finished item(s) cleared.', 'success' );
                    // Remove the finished rows from the visible UI.
                    var $rows = $( '#patch-queue-body tr' );
                    $rows.each( function() {
                        var $row = $( this );
                        var statusText = $row.find( 'td:eq(2)' ).text().toLowerCase();
                        if ( statusText.indexOf( 'pending' ) === -1 && statusText.indexOf( 'awaiting' ) === -1 ) {
                            $row.fadeOut( 300, function() { $( this ).remove(); } );
                        }
                    });
                } else {
                    self.showToast( 'No finished items to clear.', 'info' );
                }
            }).fail( function() {
                self.showToast( 'Failed to clear finished items.', 'error' );
            }).always( function() {
                $btn.prop( 'disabled', false ).html( origHtml );
            });
        },

        /* ══════════════════════════════════════════
         * PATCH QUEUE PAGINATION
         * ══════════════════════════════════════════ */
        patchQueuePage: function( page ) {
            var $rows = $( '#patch-queue-body tr' );
            var perPage = 5;
            var total = $rows.length;
            var totalPages = Math.max( 1, Math.ceil( total / perPage ) );
            if ( page > totalPages ) page = totalPages;
            if ( page < 1 ) page = 1;

            var start = ( page - 1 ) * perPage;
            var end = Math.min( start + perPage, total );

            $rows.hide();
            $rows.slice( start, end ).show();

            // Update pagination controls
            $( '#swp-patch-page-info' ).text( 'Showing ' + ( total > 0 ? start + 1 : 0 ) + '-' + end + ' of ' + total + ' patch records.' );

            var $container = $( '#swp-patch-pagination' );
            if ( ! $container.length ) return;

            var html = '';
            html += '<button data-patch-page="' + Math.max( 1, page - 1 ) + '" class="w-8 h-8 flex items-center justify-center rounded bg-surface-container-highest text-on-surface-variant hover:text-white"><span class="material-symbols-outlined" style="font-size:18px;">chevron_left</span></button>';
            for ( var i = 1; i <= totalPages; i++ ) {
                if ( i === page ) {
                    html += '<button class="w-8 h-8 flex items-center justify-center rounded bg-primary text-on-primary font-bold text-xs">' + i + '</button>';
                } else {
                    html += '<button data-patch-page="' + i + '" class="w-8 h-8 flex items-center justify-center rounded bg-surface-container-highest text-on-surface-variant hover:text-white text-xs">' + i + '</button>';
                }
            }
            html += '<button data-patch-page="' + Math.min( totalPages, page + 1 ) + '" class="w-8 h-8 flex items-center justify-center rounded bg-surface-container-highest text-on-surface-variant hover:text-white"><span class="material-symbols-outlined" style="font-size:18px;">chevron_right</span></button>';
            $container.html( html );
        },

        /* ══════════════════════════════════════════
         * DEACTIVATE PLUGIN (Kill Process)
         * ══════════════════════════════════════════ */
        deactivatePlugin: function( pluginFile, $btn ) {
            var self = this;
            var origHtml = $btn.html();
            $btn.prop( 'disabled', true ).html( SPIN + ' <span>Deactivating...</span>' );

            API.post( 'plugins/deactivate', { plugin_file: pluginFile } ).done( function( data ) {
                self.showToast( data.message || 'Plugin deactivated.', 'success' );

                // Update the row inline instead of reloading.
                var $row = $btn.closest( 'tr' );
                if ( $row.length ) {
                    // Update the status badge.
                    $row.find( '[data-status-badge]' ).html(
                        '<span class="px-2 py-0.5 rounded text-[10px] font-bold bg-surface-container-highest text-on-surface-variant">Inactive</span>'
                    );
                    $row.data( 'status', 'inactive' );
                    // Replace the kill button with a disabled label.
                    $btn.replaceWith(
                        '<span class="text-[11px] font-bold text-on-surface-variant flex items-center gap-1"><span class="material-symbols-outlined" style="font-size:14px;">block</span> Deactivated</span>'
                    );
                } else {
                    // Fallback: if not in a table (e.g., vulnerability page), just disable button.
                    $btn.prop( 'disabled', true )
                        .html( '<span class="material-symbols-outlined" style="font-size:18px;">check_circle</span> Deactivated' )
                        .addClass( 'opacity-60 pointer-events-none' );
                }
            }).fail( function( xhr ) {
                var msg = 'Deactivation failed.';
                if ( xhr.responseJSON && xhr.responseJSON.message ) msg = xhr.responseJSON.message;
                self.showToast( msg, 'error' );
                $btn.prop( 'disabled', false ).html( origHtml );
            });
        },

        /* ══════════════════════════════════════════
         * PATCH PLUGIN INLINE (no redirect)
         * ══════════════════════════════════════════ */
        patchPluginInline: function( pluginFile, $btn ) {
            var self = this;
            var origHtml = $btn.html();
            $btn.addClass( 'opacity-60 pointer-events-none' ).html( SPIN + ' <span>Patching...</span>' );

            API.post( 'patch', { plugin_file: pluginFile } ).done( function( data ) {
                self.showToast( data.message || 'Plugin patched successfully!', 'success' );
                $btn.removeClass( 'opacity-60 pointer-events-none' )
                    .html( '<span class="material-symbols-outlined" style="font-size:18px;">check_circle</span> Patched!' )
                    .addClass( 'bg-tertiary/20 text-tertiary' )
                    .off( 'click' );
            }).fail( function( xhr ) {
                var msg = 'Patch failed.';
                if ( xhr.responseJSON && xhr.responseJSON.message ) msg = xhr.responseJSON.message;
                self.showToast( msg, 'error' );
                $btn.removeClass( 'opacity-60 pointer-events-none' ).html( origHtml );
            });
        },

        /* ══════════════════════════════════════════
         * PATCH SINGLE (table row)
         * ══════════════════════════════════════════ */
        patchPlugin: function( pluginFile, $btn ) {
            var self = this;
            var origHtml = $btn.html();
            $btn.prop( 'disabled', true ).html( SPIN );

            API.post( 'patch', { plugin_file: pluginFile } ).done( function( data ) {
                self.showToast( data.message || 'Plugin updated.', 'success' );
                $btn.closest( 'tr' ).find( '.btn-patch-plugin' ).replaceWith(
                    '<span class="text-[11px] font-bold text-tertiary flex items-center gap-1"><span class="material-symbols-outlined" style="font-size:14px;">check_circle</span> Updated</span>'
                );
            }).fail( function( xhr ) {
                var msg = 'Update failed.';
                if ( xhr.responseJSON && xhr.responseJSON.message ) msg = xhr.responseJSON.message;
                self.showToast( msg, 'error' );
                $btn.prop( 'disabled', false ).html( origHtml );
            });
        },

        /* ══════════════════════════════════════════
         * PLUGINS PAGE: FILTERS + PAGINATION
         * ══════════════════════════════════════════ */
        initPluginsFilters: function() {
            var $table = $( '#plugins-table-body' );
            if ( ! $table.length ) return;

            var self = this;
            var $rows = $table.find( 'tr' );
            var currentPage = 1;
            var rowsPerPage = 10;
            var filterRisk = 'all';
            var filterStatus = 'all';
            var filterOutdated = false;

            function applyFilters() {
                var visibleRows = [];

                $rows.each( function() {
                    var $row = $( this );
                    var risk   = ( $row.data( 'risk' ) || 'none' ).toString().toLowerCase();
                    var status = ( $row.data( 'status' ) || 'active' ).toString().toLowerCase();
                    var outdated = $row.data( 'outdated' ) === true || $row.data( 'outdated' ) === 'true' || $row.data( 'outdated' ) === 1;
                    var show = true;

                    if ( filterRisk !== 'all' ) {
                        if ( filterRisk === 'critical' && risk !== 'critical' ) show = false;
                        if ( filterRisk === 'high' && risk !== 'high' ) show = false;
                        if ( filterRisk === 'medium-low' && !( risk === 'medium' || risk === 'low' || risk === 'none' ) ) show = false;
                    }
                    if ( filterStatus !== 'all' ) {
                        if ( filterStatus === 'active' && status !== 'active' ) show = false;
                        if ( filterStatus === 'inactive' && status !== 'inactive' ) show = false;
                    }
                    if ( filterOutdated && ! outdated ) show = false;

                    if ( show ) {
                        visibleRows.push( $row );
                    }
                    $row.hide();
                });

                // Pagination
                var totalVisible = visibleRows.length;
                var totalPages = Math.max( 1, Math.ceil( totalVisible / rowsPerPage ) );
                if ( currentPage > totalPages ) currentPage = totalPages;
                var start = ( currentPage - 1 ) * rowsPerPage;
                var end = Math.min( start + rowsPerPage, totalVisible );

                for ( var i = start; i < end; i++ ) {
                    visibleRows[i].show();
                }

                $( '#swp-filter-count' ).text( 'Showing ' + ( totalVisible > 0 ? ( start + 1 ) : 0 ) + '-' + end + ' of ' + totalVisible );
                $( '#swp-total-count' ).text( totalVisible + ' total' );
            }

            // Risk filter
            $( document ).on( 'change', '#swp-filter-risk', function() {
                var val = $( this ).val();
                if ( val.toLowerCase().indexOf( 'critical' ) !== -1 ) filterRisk = 'critical';
                else if ( val.toLowerCase().indexOf( 'high' ) !== -1 ) filterRisk = 'high';
                else if ( val.toLowerCase().indexOf( 'medium' ) !== -1 ) filterRisk = 'medium-low';
                else filterRisk = 'all';
                currentPage = 1;
                applyFilters();
            });

            // Status filter
            $( document ).on( 'click', '[data-filter-status]', function() {
                filterStatus = $( this ).data( 'filter-status' );
                $( '[data-filter-status]' ).removeClass( 'bg-primary-container text-on-primary font-semibold' ).addClass( 'text-slate-400 font-medium' );
                $( this ).addClass( 'bg-primary-container text-on-primary font-semibold' ).removeClass( 'text-slate-400 font-medium' );
                currentPage = 1;
                applyFilters();
            });

            // Outdated toggle
            $( document ).on( 'click', '#swp-toggle-outdated', function() {
                filterOutdated = ! filterOutdated;
                var $knob = $( this ).find( '.swp-toggle-knob' );
                if ( filterOutdated ) {
                    $( this ).addClass( 'bg-primary' ).removeClass( 'bg-surface-container-highest' );
                    $knob.css( 'transform', 'translateX(24px)' );
                } else {
                    $( this ).removeClass( 'bg-primary' ).addClass( 'bg-surface-container-highest' );
                    $knob.css( 'transform', 'translateX(0)' );
                }
                currentPage = 1;
                applyFilters();
            });

            // Pagination buttons (top + bottom)
            $( document ).on( 'click', '#swp-page-first', function() { currentPage = 1; applyFilters(); });
            $( document ).on( 'click', '#swp-page-prev, #swp-page-prev-bottom', function() { if ( currentPage > 1 ) currentPage--; applyFilters(); });
            $( document ).on( 'click', '#swp-page-next, #swp-page-next-bottom', function() {
                var totalPages = Math.max( 1, Math.ceil( visibleCount() / rowsPerPage ) );
                if ( currentPage < totalPages ) currentPage++;
                applyFilters();
            });
            $( document ).on( 'click', '#swp-page-last', function() {
                currentPage = Math.max( 1, Math.ceil( visibleCount() / rowsPerPage ) );
                applyFilters();
            });

            function visibleCount() {
                var count = 0;
                $rows.each( function() {
                    var $r = $( this );
                    var risk   = ( $r.data( 'risk' ) || 'none' ).toString().toLowerCase();
                    var status = ( $r.data( 'status' ) || 'active' ).toString().toLowerCase();
                    var outdated = $r.data( 'outdated' ) === true || $r.data( 'outdated' ) === 'true' || $r.data( 'outdated' ) === 1;
                    var show = true;
                    if ( filterRisk !== 'all' ) {
                        if ( filterRisk === 'critical' && risk !== 'critical' ) show = false;
                        if ( filterRisk === 'high' && risk !== 'high' ) show = false;
                        if ( filterRisk === 'medium-low' && !( risk === 'medium' || risk === 'low' || risk === 'none' ) ) show = false;
                    }
                    if ( filterStatus !== 'all' ) {
                        if ( filterStatus === 'active' && status !== 'active' ) show = false;
                        if ( filterStatus === 'inactive' && status !== 'inactive' ) show = false;
                    }
                    if ( filterOutdated && ! outdated ) show = false;
                    if ( show ) count++;
                });
                return count;
            }

            // Rows per page
            $( document ).on( 'change', '#swp-rows-per-page', function() {
                rowsPerPage = parseInt( $( this ).val(), 10 ) || 10;
                currentPage = 1;
                applyFilters();
            });

            // Initial render
            applyFilters();
        },

        /* ══════════════════════════════════════════
         * SAVE SETTINGS
         * ══════════════════════════════════════════ */
        saveSettings: function() {
            var self = this;
            var $btn = $( '#btn-save-settings' );
            var origText = $btn.text();
            var settings = {};

            var apiKeyVal = $( '#swp_api_key' ).val();
            if ( typeof apiKeyVal !== 'undefined' ) settings.api_key = apiKeyVal;

            if ( $( '#swp_email_enabled' ).length ) settings.email_enabled = $( '#swp_email_enabled' ).is( ':checked' );
            if ( $( '#swp_webhook_enabled' ).length ) settings.webhook_enabled = $( '#swp_webhook_enabled' ).is( ':checked' );

            var webhookUrl = $( '#swp_webhook_url' ).val();
            if ( typeof webhookUrl !== 'undefined' ) settings.webhook_url = webhookUrl;

            if ( $( '#swp-auto-patch-toggle' ).length ) settings.auto_patch_enabled = $( '#swp-auto-patch-toggle' ).is( ':checked' );

            var matrix = {};
            $( 'input[name^="swp_matrix"]' ).each( function() {
                var name = $( this ).attr( 'name' );
                var match = name.match( /swp_matrix\[(\w+)]\[(\w+)]/ );
                if ( match ) {
                    if ( ! matrix[ match[1] ] ) matrix[ match[1] ] = {};
                    matrix[ match[1] ][ match[2] ] = $( this ).is( ':checked' );
                }
            });
            if ( Object.keys( matrix ).length ) settings.severity_matrix = matrix;

            var paymentEnv = $( '#swp_payment_env' ).val();
            if ( typeof paymentEnv !== 'undefined' ) settings.payment_env = paymentEnv;
            var paymentPk = $( '#swp_payment_public_key' ).val();
            if ( typeof paymentPk !== 'undefined' ) settings.payment_public_key = paymentPk;
            var paymentSk = $( '#swp_payment_secret_key' ).val();
            if ( typeof paymentSk !== 'undefined' ) settings.payment_secret_key = paymentSk;

            $btn.prop( 'disabled', true ).text( 'Saving...' );

            API.post( 'settings', settings ).done( function() {
                self.showToast( 'Settings saved successfully.', 'success' );
            }).fail( function( xhr ) {
                var msg = 'Failed to save settings.';
                if ( xhr.responseJSON && xhr.responseJSON.message ) msg = xhr.responseJSON.message;
                self.showToast( msg, 'error' );
            }).always( function() {
                $btn.prop( 'disabled', false ).text( origText );
            });
        },

        /* ══════════════════════════════════════════
         * TOAST NOTIFICATION SYSTEM
         * ══════════════════════════════════════════ */
        createToastContainer: function() {
            if ( $( '#swp-toast-container' ).length ) return;
            $( 'body' ).append(
                '<div id="swp-toast-container" style="position:fixed;top:1rem;right:1rem;z-index:999999;display:flex;flex-direction:column;gap:0.5rem;pointer-events:none;"></div>'
            );
        },

        showToast: function( message, type ) {
            type = type || 'info';
            var colors = {
                success: 'background:rgba(16,185,129,0.95);color:#fff;',
                error:   'background:rgba(239,68,68,0.95);color:#fff;',
                warning: 'background:rgba(245,158,11,0.95);color:#fff;',
                info:    'background:rgba(59,130,246,0.95);color:#fff;'
            };
            var icons = { success: 'check_circle', error: 'error', warning: 'warning', info: 'info' };

            var $toast = $(
                '<div style="' + ( colors[ type ] || colors.info ) +
                'padding:0.75rem 1.25rem;border-radius:0.5rem;font-size:0.8125rem;font-weight:600;' +
                'display:flex;align-items:center;gap:0.5rem;pointer-events:auto;box-shadow:0 4px 12px rgba(0,0,0,0.3);' +
                'transform:translateX(120%);transition:transform 0.3s ease;max-width:28rem;">' +
                '<span class="material-symbols-outlined" style="font-size:18px;">' + icons[ type ] + '</span>' +
                '<span>' + this.escHtml( message ) + '</span></div>'
            );

            $( '#swp-toast-container' ).append( $toast );
            setTimeout( function() { $toast.css( 'transform', 'translateX(0)' ); }, 50 );
            setTimeout( function() {
                $toast.css( 'transform', 'translateX(120%)' );
                setTimeout( function() { $toast.remove(); }, 350 );
            }, 4000 );
        },

        /* ══════════════════════════════════════════
         * CHECKOUT VALIDATION & MASKING
         * ══════════════════════════════════════════ */
        initCheckoutValidation: function() {
            var self = this;
            
            // ── Card Number Masking (Only numbers, max 16, grouped by 4) ──
            $( document ).on( 'input', '#swp-card-number', function() {
                var val = $( this ).val().replace( /\D/g, '' ).substring( 0, 16 );
                var masked = val.match( /.{1,4}/g ) ? val.match( /.{1,4}/g ).join( ' ' ) : val;
                $( this ).val( masked );
            });

            // ── Expiry Date Masking (MM / YY) ──
            $( document ).on( 'input', '#swp-card-expiry', function() {
                var val = $( this ).val().replace( /\D/g, '' ).substring( 0, 4 );
                if ( val.length >= 2 ) {
                    var month = parseInt( val.substring( 0, 2 ), 10 );
                    if ( month > 12 ) val = '12' + val.substring( 2 );
                    if ( month === 0 ) val = '01' + val.substring( 2 );
                    val = val.substring( 0, 2 ) + ' / ' + val.substring( 2 );
                }
                $( this ).val( val );
            });

            // ── CVV Masking (Only numbers, max 4) ──
            $( document ).on( 'input', '#swp-card-cvc', function() {
                var val = $( this ).val().replace( /\D/g, '' ).substring( 0, 4 );
                $( this ).val( val );
            });

            // ── Cardholder Name (Only letters and spaces) ──
            $( document ).on( 'input', '#swp-card-name', function() {
                var val = $( this ).val().replace( /[^a-zA-Z\s]/g, '' );
                $( this ).val( val );
            });

            // ── Handle Checkout Form Submission ──
            $( document ).on( 'click', '#btn-checkout-submit', function( e ) {
                e.preventDefault();
                var $btn = $( this );
                
                // Basic validation
                var cardNum = $( '#swp-card-number' ).val().replace( /\s/g, '' );
                var expiry  = $( '#swp-card-expiry' ).val().replace( /\s/g, '' );
                var cvv     = $( '#swp-card-cvc' ).val();
                var name    = $( '#swp-card-name' ).val();
                var country = $( '#swp-card-country' ).val();

                if ( cardNum.length < 13 || ! /^\d+$/.test( cardNum ) ) {
                    self.showToast( 'Please enter a valid credit card number.', 'error' );
                    $( '#swp-card-number' ).focus();
                    return;
                }
                if ( expiry.length < 4 ) {
                    self.showToast( 'Please enter a valid expiry date (MM/YY).', 'error' );
                    $( '#swp-card-expiry' ).focus();
                    return;
                }
                if ( cvv.length < 3 ) {
                    self.showToast( 'Please enter a valid CVV/CVC.', 'error' );
                    $( '#swp-card-cvc' ).focus();
                    return;
                }
                if ( name.trim().length < 3 ) {
                    self.showToast( 'Please enter the cardholder name.', 'error' );
                    $( '#swp-card-name' ).focus();
                    return;
                }
                if ( ! country ) {
                    self.showToast( 'Please select your country.', 'error' );
                    $( '#swp-card-country' ).focus();
                    return;
                }

                var origHtml = $btn.html();
                $btn.prop( 'disabled', true ).html( SPIN + ' <span>Processing...</span>' );
                
                // Simulate payment processing for 2 seconds
                self.showToast( 'Processing your subscription...', 'info' );
                setTimeout( function() {
                    // Update tier to pro via settings
                    API.post( 'settings', { tier: 'pro' } ).done( function() {
                        self.showToast( 'Subscription activated! Welcome to Pro Sentinel.', 'success' );

                        // ── Show inline success overlay (no page reload) ──
                        var $form = $btn.closest( '.lg\\:col-span-7, .space-y-12' ).first();
                        if ( ! $form.length ) $form = $btn.closest( 'div' ).parent();

                        $form.html(
                            '<div class="flex flex-col items-center justify-center py-24 text-center space-y-8">' +
                                '<div class="w-24 h-24 rounded-full bg-tertiary/20 flex items-center justify-center" style="animation:pulse 2s ease infinite;">' +
                                    '<span class="material-symbols-outlined text-tertiary" style="font-size:48px;font-variation-settings:\'FILL\' 1;">verified</span>' +
                                '</div>' +
                                '<h2 class="font-headline text-3xl font-bold text-on-surface">Welcome to Pro Sentinel</h2>' +
                                '<p class="text-on-surface-variant max-w-md">Your 3-day free trial is now active. All Pro features have been unlocked.</p>' +
                                '<a href="' + securewpSentinel.admin_url + '?page=securewp-sentinel&screen=dashboard" ' +
                                    'class="px-8 py-3 bg-gradient-to-r from-primary to-primary-container text-on-primary font-bold rounded-lg no-underline hover:shadow-lg transition-all">' +
                                    'Go to Dashboard →' +
                                '</a>' +
                            '</div>'
                        );

                        // ── Update sidebar tier badge dynamically ──
                        var $tierLabel = $( '.swp-sidebar' ).find( 'p:contains("Tier")' );
                        if ( $tierLabel.length ) {
                            $tierLabel.text( 'Pro Sentinel — Active' ).removeClass( 'text-slate-500' ).addClass( 'text-tertiary' );
                        }
                    }).fail( function() {
                        self.showToast( 'Subscription processing failed. Please try again.', 'error' );
                        $btn.prop( 'disabled', false ).html( origHtml );
                    });
                }, 2000 );
            });
        },

        /* ══════════════════════════════════════════
         * PLACEHOLDER VISIBILITY FIX
         * ══════════════════════════════════════════ */
        fixPlaceholderVisibility: function() {
            // Ensure placeholder text is visible inside the Sentinel dark UI.
            // This is a JS-side supplement to the CSS rule in AdminPage.php.
            if ( document.getElementById( 'swp-placeholder-fix' ) ) return;
            var style = document.createElement( 'style' );
            style.id = 'swp-placeholder-fix';
            style.textContent =
                '#securewp-sentinel-app ::placeholder { color: rgba(218,226,253,0.4) !important; opacity:1 !important; }' +
                '#securewp-sentinel-app input:focus::placeholder { color: rgba(218,226,253,0.2) !important; }' +
                '#securewp-sentinel-app select { color: inherit; }';
            document.head.appendChild( style );
        },

        /* ── Utility ──────────────────────────────── */
        escHtml: function( str ) {
            if ( ! str ) return '';
            var div = document.createElement( 'div' );
            div.appendChild( document.createTextNode( str ) );
            return div.innerHTML;
        }
    };

    /* ── Add spin keyframes ───────────────────────── */
    if ( ! document.getElementById( 'swp-spin-style' ) ) {
        var style = document.createElement( 'style' );
        style.id = 'swp-spin-style';
        style.textContent = '@keyframes spin{from{transform:rotate(0deg)}to{transform:rotate(360deg)}}';
        document.head.appendChild( style );
    }

    $( document ).ready( function() {
        SecureWP.init();

        // Remove any WordPress admin notices that appear on Sentinel pages
        $( '.notice, .updated, .update-nag, .error' ).not( '#swp-toast-container *' ).remove();
    });

})( jQuery );
