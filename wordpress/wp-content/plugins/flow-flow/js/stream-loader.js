/* Flow-Flow Stream Loader */
(function() {
    "use strict";

    var timer, abortTimer;
    
    // Polling for jQuery
    timer = setInterval(function () {
        if (window.jQuery) {
            clearInterval(timer);
            clearTimeout(abortTimer);
            startProcessing(window.jQuery);
        }
    }, 67);

    abortTimer = setTimeout(function () {
        if (!window.jQuery) {
            clearInterval(timer);
            console.log('FLOW-FLOW DEBUG MESSAGE: No jQuery on page, please make sure it is loaded because jQuery is plugin requirement');
        }
    }, 20000);

    function startProcessing($) {
        
        function initStream(config) {
            
            // Unpack config
            var hash = config.hash;
            var js_opts = config.js_opts; // This contains global options
            var streamOpts = config.stream; // This is the stream configuration
            var ads = config.ads;
            
            // Set global options if not set
            if (!window.FlowFlowOpts) window.FlowFlowOpts = js_opts;
            // Merge streams into global options
            if (!window.FlowFlowOpts.streams) window.FlowFlowOpts.streams = {};
            
            var opts = window.FlowFlowOpts;
            
            var FF_resource = window.FF_resource || {
                scriptDeferred: $.Deferred(),
                styleDeferred: $.Deferred(),
                scriptLoading: false,
                styleLoading: false
            };

            if (!window.FF_resource) window.FF_resource = FF_resource;
            
            // Determine layout and modify streamOpts if needed (logic from original PHP)
            streamOpts.shop = config.domain;
            streamOpts.plugin = 'flow_flow';
            streamOpts.trueLayout = streamOpts.layout;

            if (streamOpts.layout == 'carousel') {
                 streamOpts['layout'] = 'grid';
                 streamOpts['g-ratio-h'] = "1";
                 streamOpts['g-ratio-img'] = "1/2";
                 streamOpts['g-ratio-w'] = "1";
                 streamOpts['g-overlay'] = "yep";
                 streamOpts['c-overlay'] = "yep";
                 streamOpts['s-desktop'] = "0"; // reset spacers
                 streamOpts['s-laptop'] = "0";
                 streamOpts['s-smart-l'] = "0";
                 streamOpts['s-smart-p'] = "0";
                 streamOpts['s-tablet-l'] = "0";
                 streamOpts['s-tablet-p'] = "0";
            } else if (streamOpts.layout == 'list') {
                 streamOpts['layout'] = 'masonry';
            }

            if (ads) streamOpts.ads = ads;
            
            opts.streams['stream' + streamOpts.id] = streamOpts;
            
            var $cont = $("[data-plugin='flow_flow']" + String.fromCharCode(35) + "ff-stream-" + config.id);
            
            // Ensure container min-height
            var isMobile = /android|blackBerry|iphone|ipad|ipod|opera mini|iemobile/i.test(navigator.userAgent);
            $cont.addClass('ff-layout-' + streamOpts.trueLayout);
            if (!isMobile && streamOpts.trueLayout !== 'carousel') $cont.css('minHeight', '500px');

            // Prepare overlay template mods if needed
            var layout_pre = streamOpts.layout.charAt(0);
            var isOverlay = layout_pre === 'j' || streamOpts[layout_pre + '-overlay'] === 'yep' && streamOpts.trueLayout !== 'list';
            var imgIndex;
            if (isOverlay) {
                 if (streamOpts.template[0] !== 'image') {
                     for (var i = 0, len = streamOpts.template.length; i < len; i++) {
                         if (streamOpts.template[i] === 'image') imgIndex = i;
                     }
                     streamOpts.template.splice(0, 0, streamOpts.template.splice(imgIndex, 1)[0]);
                 }
                 streamOpts.isOverlay = true;
            }

            // Colorpicker for moderation
            if (config.moderation && config.boosted) {
                 if (!FF_resource.colorpicker) {
                     var script = document.createElement('script');
                     script.src = config.plugin_directory + "/js/spectrum.js?ver=" + config.version;
                     script.async = true;
                     document.body.appendChild(script);

                     var style = document.createElement('link');
                     style.type = "text/css";
                     style.id = "ff_style_spectrum";
                     style.rel = "stylesheet";
                     style.href = config.plugin_directory + "/css/spectrum.css?ver=" + config.version;
                     style.media = "screen";
                     document.getElementsByTagName("head")[0].appendChild(style);

                     FF_resource.colorpicker = true;
                 }
            }
            
            // Load Core JS
            if (FF_resource.scriptDeferred.state() === 'pending' && !FF_resource.scriptLoading) {
                 var scriptPublic = document.createElement('script');
                 scriptPublic.src = config.plugin_directory + "/js/public.js?ver=" + config.version;
                 scriptPublic.onload = function() {
                     FF_resource.scriptDeferred.resolve();
                 };
                 document.body.appendChild(scriptPublic);
                 FF_resource.scriptLoading = true;
            }
            
            // Load Core CSS
            if (FF_resource.styleDeferred.state() === 'pending' && !FF_resource.styleLoading) {
                 var stylePublic = document.createElement('link');
                 stylePublic.type = "text/css";
                 stylePublic.id = "ff_style";
                 stylePublic.rel = "stylesheet";
                 stylePublic.href = config.plugin_directory + "/css/public.css?ver=" + config.version;
                 stylePublic.media = "screen";
                 stylePublic.onload = function() {
                     FF_resource.styleDeferred.resolve();
                 };
                 // Insert before first element in head
                 var head = document.getElementsByTagName("head")[0];
                 head.insertBefore(stylePublic, head.firstChild);
                 FF_resource.styleLoading = true;
            }

            // Prepare Data for AJAX
            var dataValues = {
                 'shop': config.domain,
                 'action': 'fetch_posts',
                 'stream-id': config.id,
                 'disable-cache': config.disableCache ? '1' : '', 
                 'hash': hash,
                 'page': config.page,
                 'preview': config.is_preview ? '1' : '0',
                 'token': js_opts.token || '',
                 'boosted': config.boosted ? '1' : '0'
            };

            // Cache Support
            var isLS = isLocalStorageNameSupported();
            var ajaxDeferred;
            
            if (config.admin) {
                 ajaxDeferred = $.get(opts.ajaxurl, dataValues);
            } else {
                 ajaxDeferred = (isLS && sessionStorage.getItem(hash)) ? {} : $.get(opts.ajaxurl, dataValues);
            }

            $.when(ajaxDeferred, FF_resource.scriptDeferred, FF_resource.styleDeferred).done(function (data) {
                 var response, $errCont;
                 var original = config.admin ? data[0] : ( (isLS && sessionStorage.getItem(hash)) ? JSON.parse(sessionStorage.getItem(hash)) : data[0] );
                 
                 try {
                     response = original;
                 } catch (e) {
                     if (opts.isAdmin || opts.isLog) {
                          $errCont = $('<div class="ff-errors"><div class="ff-disclaim">Error parsing response.</div><div class="ff-err-info">' + (original == '' ? 'Empty response' : original) + '</div></div>');
                          $cont.before($errCont);
                     }
                     return;
                 }

                 if (!response) {
                     console.log('FLOW-FLOW: null response');
                     return;
                 }

                 // Ads processing
                 if (config.ads) {
                      var newArr = [];
                      var post, ad;
                      var items = response.items || [];
                      for (var i = 0, len = items.length; i < len; i++) {
                          post = items[i];
                          if (config.ads[i]) {
                              ad = config.ads[i];
                              ad.id = 'ad_el_' + ad.id;
                              newArr.push(ad);
                              delete config.ads[i];
                          }
                          newArr.push(post);
                      }
                      response.items = newArr;
                 }

                 opts.streams['stream' + streamOpts.id]['items'] = response;

                 // Dependencies loading
                 if (!FlowFlowOpts.dependencies) FlowFlowOpts.dependencies = {};
                 
                 if (config.dependencies) {
                     config.dependencies.forEach(function(name) {
                         if (!FlowFlowOpts.dependencies[name]) FlowFlowOpts.dependencies[name] = true;
                     });
                 }

                 FlowFlow.extensionResourcesRequests = FlowFlow.extensionResourcesRequests || [];
                 var request, extension, style;
                 
                 for (extension in FlowFlowOpts.dependencies) {
                     if (FlowFlowOpts.dependencies[extension] && FlowFlowOpts.dependencies[extension] !== 'loaded') {
                          request = $.getScript(config.plugin_base + '-' + extension + '/js/ff_' + extension + '_public.js?ver=' + config.version);
                          FlowFlow.extensionResourcesRequests.push(request);
                          
                          style = document.createElement('link');
                          style.type = "text/css";
                          style.rel = "stylesheet";
                          style.id = "ff_ad_style_" + extension;
                          style.href = config.plugin_base + '-' + extension + '/css/ff_' + extension + '_public.css?ver=' + config.version;
                          style.media = "screen";
                          document.getElementsByTagName("head")[0].appendChild(style);
                          
                          FlowFlowOpts.dependencies[extension] = 'loaded';
                     }
                 }

                 var resourcesLoaded = $.when.apply($, FlowFlow.extensionResourcesRequests);
                 
                 resourcesLoaded.done(function() {
                      console.log('FLOW-FLOW data', response);
                      var $stream = FlowFlow.buildStreamWith(response, streamOpts, config.moderation, FlowFlowOpts.dependencies);
                      
                      if (!config.admin && isLS && response.items.length > 0 && response.hash.length > 0) {
                          sessionStorage.setItem(response.hash, JSON.stringify(original));
                      }
                      
                      var num = streamOpts.layout === 'compact' || (streamOpts.mobileslider === 'yep' && isMobile) ? (streamOpts.mobileslider === 'yep' ? 3 : streamOpts['cards-num']) : false;

                      $cont.append($stream);
                      
                      if (typeof $stream !== 'string') {
                          FlowFlow.setupGrid($cont.find('.ff-stream-wrapper'), num, streamOpts.scrolltop === 'yep', streamOpts.gallery === 'yep', streamOpts, $cont);
                      }

                      setTimeout(function () {
                          $cont.find('.ff-header').removeClass('ff-loading').end().find('.ff-loader').addClass('ff-squeezed').delay(300).hide();
                      }, 0);

                      // Trigger Event for Addons (replaces do_action('ff_add_view_action'))
                      $(document).trigger('flow-flow-view-action', [ streamOpts, response, opts ]);

                 }).fail(function() {
                      console.log('Flow-Flow: resource loading failed');
                 });

                 var isErr = response.status === "errors";
                 if ((opts.isAdmin || opts.isLog) && isErr) {
                      $errCont = $('<div class="ff-errors"><div class="ff-err-info">Admin message: Feed errors encountered, check feeds in plugin settings.</div></div>');
                      $cont.before($errCont);
                 }

            });
        }

        function isLocalStorageNameSupported() {
            var testKey = 'test', storage = window.sessionStorage;
            try {
                storage.setItem(testKey, '1');
                storage.removeItem(testKey);
                return true;
            } catch (error) {
                return false;
            }
        }
        
        // Process Queue
        window.flow_flow_streams = window.flow_flow_streams || [];
        var queue = window.flow_flow_streams;
        
        // Override push to process new items immediately
        queue.push = function(config) {
            Array.prototype.push.call(this, config);
            initStream(config);
        };
        
        // Process existing items
        queue.forEach(function(config) {
            initStream(config);
        });
    }

})();
