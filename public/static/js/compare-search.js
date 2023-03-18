/*!
 * # Semantic UI 2.4.2 - Search
 * http://github.com/semantic-org/semantic-ui/
 *
 *
 * Released under the MIT license
 * http://opensource.org/licenses/MIT
 *
 */
;(function ($, window, document, undefined) {
    'use strict';
    window = (typeof window != 'undefined' && window.Math == Math) ? window : (typeof self != 'undefined' && self.Math == Math) ? self : Function('return this')();

    $.fn.search = function (parameters) {
        var $allModules = $(this),
            moduleSelector = $allModules.selector || '',
            time = new Date().getTime(),
            performance = [],
            query = arguments[0],
            methodInvoked = (typeof query == 'string'),
            queryArguments = [].slice.call(arguments, 1),
            returnedValue;

        $(this).each(function () {
                var settings = ($.isPlainObject(parameters)) ? $.extend(true, {}, $.fn.search.settings, parameters) : $.extend({}, $.fn.search.settings),
                    className = settings.className,
                    metadata = settings.metadata,
                    regExp = settings.regExp,
                    fields = settings.fields,
                    selector = settings.selector,
                    error = settings.error,
                    namespace = settings.namespace,
                    eventNamespace = '.' + namespace,
                    moduleNamespace = namespace + '-module',
                    $module = $(this),
                    $prompt = $module.find(selector.prompt),
                    $searchButton = $module.find(selector.searchButton),
                    $results = $module.find(selector.results),
                    $result = $module.find(selector.result),
                    $category = $module.find(selector.category),
                    element = this,
                    instance = $module.data(moduleNamespace),
                    disabledBubbled = false,
                    resultsDismissed = false,
                    module;

                module = {
                    initialize: function () {
                        module.verbose('Initializing module');
                        module.get.settings();
                        module.determine.searchFields();
                        module.bind.events();
                        module.set.type();
                        module.create.results();
                        module.instantiate();
                    },
                    instantiate: function () {
                        module.verbose('Storing instance of module', module);
                        instance = module;
                        $module.data(moduleNamespace, module);
                    },
                    destroy: function () {
                        module.verbose('Destroying instance');
                        $module
                            .off(eventNamespace)
                            .removeData(moduleNamespace)
                        ;
                    },
                    refresh: function () {
                        module.debug('Refreshing selector cache');
                        $prompt = $module.find(selector.prompt);
                        $searchButton = $module.find(selector.searchButton);
                        $category = $module.find(selector.category);
                        $results = $module.find(selector.results);
                        $result = $module.find(selector.result);
                    },
                    refreshResults: function () {
                        $results = $module.find(selector.results);
                        $result = $module.find(selector.result);
                    },
                    bind: {
                        events: function () {
                            module.verbose('Binding events to search');
                            if (settings.automatic) {
                                $module.on(module.get.inputEvent() + eventNamespace, selector.prompt, module.event.input);
                                $prompt.attr('autocomplete', 'off');
                            }
                            $module
                                // prompt
                                .on('focus' + eventNamespace, selector.prompt, module.event.focus)
                                .on('blur' + eventNamespace, selector.prompt, module.event.blur)
                                .on('keydown' + eventNamespace, selector.prompt, module.handleKeyboard)
                                // search button
                                .on('click' + eventNamespace, selector.searchButton, module.query)
                                // results
                                .on('mousedown' + eventNamespace, selector.results, module.event.result.mousedown)
                                .on('mouseup' + eventNamespace, selector.results, module.event.result.mouseup)
                                .on('click' + eventNamespace, selector.result, module.event.result.click);
                        }
                    },
                    determine: {
                        searchFields: function () {
                            // this makes sure $.extend does not add specified search fields to default fields
                            // this is the only setting which should not extend defaults
                            if (parameters && parameters.searchFields !== undefined) {
                                settings.searchFields = parameters.searchFields;
                            }
                        }
                    },
                    event: {
                        input: function () {
                            if (settings.searchDelay) {
                                clearTimeout(module.timer);
                                module.timer = setTimeout(function () {
                                    if (module.is.focused())
                                        module.query();
                                }, settings.searchDelay);
                            } else
                                module.query();
                        },
                        focus: function () {
                            module.set.focus();

                            if(( module.is.focused() && module.get.value() === '' ) && module.can.show() && module.has.results())
                                module.showResults();

                            if (settings.searchOnFocus && module.has.minimumCharacters()) {
                                module.query(function () {
                                    if (module.can.show()) {
                                        module.showResults();
                                    }
                                });
                            }
                        },
                        blur: function (event) {
                            var pageLostFocus = (document.activeElement === this),
                                callback = function () {
                                    module.cancel.query();
                                    module.remove.focus();
                                    module.timer = setTimeout(module.hideResults, settings.hideDelay);
                                };

                            if (pageLostFocus)
                                return;

                            resultsDismissed = false;
                            if (module.resultsClicked) {
                                module.debug('Determining if user action caused search to close');
                                $module.one('click.close' + eventNamespace, selector.results, function (event) {
                                    if (module.is.inMessage(event) || disabledBubbled) {
                                        $prompt.focus();
                                        return;
                                    }
                                    disabledBubbled = false;
                                    if (!module.is.animating() && !module.is.hidden()) {
                                        callback();
                                    }
                                });
                            } else {
                                module.debug('Input blurred without user action, closing results');
                                callback();
                            }
                        },
                        result: {
                            mousedown: function () {
                                module.resultsClicked = true;
                            },
                            mouseup: function () {
                                module.resultsClicked = false;
                            },
                            click: function (event) {
                                module.debug('Search result selected');
                                var $result = $(this),
                                    $title = $result.find(selector.title).eq(0),
                                    $link = $result.is('a[href]') ? $result : $result.find('a[href]').eq(0),
                                    href = $link.attr('href') || false,
                                    target = $link.attr('target') || false,
                                    title = $title.html(),
                                    // title is used for result lookup
                                    value = ($title.length > 0) ? $title.text() : false,
                                    results = module.get.results(),
                                    result = $result.data(metadata.result) || module.get.result(value, results),
                                    returnedValue;

                                if ($.isFunction(settings.onSelect)) {
                                    if (settings.onSelect.call(element, result, results) === false) {
                                        module.debug('Custom onSelect callback cancelled default select action');
                                        disabledBubbled = true;
                                        return;
                                    }
                                }
                                module.hideResults();

                                if (value)
                                    module.set.value(value);

                                if (href) {
                                    module.verbose('Opening search link found in result', $link);
                                    if (target == '_blank' || event.ctrlKey)
                                        window.open(href);
                                    else
                                        window.location.href = (href);
                                }
                            }
                        }
                    },
                    handleKeyboard: function (event) {
                        // force selector refresh
                        var $result = $module.find(selector.result),
                            $category = $module.find(selector.category),
                            $activeResult = $result.filter('.' + className.active),
                            currentIndex = $result.index($activeResult),
                            resultSize = $result.length,
                            hasActiveResult = $activeResult.length > 0,
                            keyCode = event.which,
                            keys = {
                                backspace: 8,
                                enter: 13,
                                escape: 27,
                                upArrow: 38,
                                downArrow: 40
                            },
                            newIndex;

                        // search shortcuts
                        if (keyCode == keys.escape) {
                            module.verbose('Escape key pressed, blurring search field');
                            module.hideResults();
                            resultsDismissed = true;
                        }

                        if (module.is.visible()) {
                            if (keyCode == keys.enter) {
                                module.verbose('Enter key pressed, selecting active result');
                                if ($result.filter('.' + className.active).length > 0) {
                                    module.event.result.click.call($result.filter('.' + className.active), event);
                                    event.preventDefault();
                                    return false;
                                }
                            } else if (keyCode == keys.upArrow && hasActiveResult) {
                                module.verbose('Up key pressed, changing active result');
                                newIndex = (currentIndex - 1 < 0) ? currentIndex : currentIndex - 1;
                                $category.removeClass(className.active);
                                $result.removeClass(className.active)
                                    .eq(newIndex)
                                    .addClass(className.active)
                                    .closest($category)
                                    .addClass(className.active);
                                event.preventDefault();
                            } else if (keyCode == keys.downArrow) {
                                module.verbose('Down key pressed, changing active result');
                                newIndex = (currentIndex + 1 >= resultSize) ? currentIndex : currentIndex + 1;
                                $category.removeClass(className.active);
                                $result.removeClass(className.active)
                                    .eq(newIndex)
                                    .addClass(className.active)
                                    .closest($category)
                                    .addClass(className.active);
                                event.preventDefault();
                            }
                        } else {
                            // query shortcuts
                            if (keyCode == keys.enter) {
                                module.verbose('Enter key pressed, executing query');
                                module.query();
                                module.set.buttonPressed();
                                $prompt.one('keyup', module.remove.buttonFocus);
                            }
                        }
                    },
                    setup: {
                        api: function (searchTerm, callback) {
                            var
                                apiSettings = {
                                    debug: settings.debug,
                                    on: false,
                                    cache: settings.cache,
                                    action: 'search',
                                    urlData: {
                                        query: searchTerm
                                    },
                                    onSuccess: function (response) {
                                        module.parse.response.call(element, response, searchTerm);
                                        callback();
                                    },
                                    onFailure: function () {
                                        module.displayMessage(error.serverError);
                                        callback();
                                    },
                                    onAbort: function (response) {
                                    },
                                    onError: module.error
                                },
                                searchHTML
                            ;
                            $.extend(true, apiSettings, settings.apiSettings);
                            module.verbose('Setting up API request', apiSettings);
                            $module.api(apiSettings);
                        }
                    },
                    can: {
                        useAPI: function () {
                            return $.fn.api !== undefined;
                        },
                        show: function () {
                            return module.is.focused() && !module.is.visible() && !module.is.empty();
                        },
                        transition: function () {
                            return settings.transition && $.fn.transition !== undefined && $module.transition('is supported');
                        }
                    },
                    is: {
                        animating: function () {
                            return $results.hasClass(className.animating);
                        },
                        hidden: function () {
                            return $results.hasClass(className.hidden);
                        },
                        inMessage: function (event) {
                            if (!event.target) {
                                return;
                            }
                            var
                                $target = $(event.target),
                                isInDOM = $.contains(document.documentElement, event.target)
                            ;
                            return (isInDOM && $target.closest(selector.message).length > 0);
                        },
                        empty: function () {
                            return ($results.html() === '');
                        },
                        visible: function () {
                            return ($results.filter(':visible').length > 0);
                        },
                        focused: function () {
                            return ($prompt.filter(':focus').length > 0);
                        }
                    },
                    get: {
                        settings: function () {
                            if ($.isPlainObject(parameters) && parameters.searchFullText) {
                                settings.fullTextSearch = parameters.searchFullText;
                                module.error(settings.error.oldSearchSyntax, element);
                            }
                        },
                        inputEvent: function () {
                            var prompt = $prompt[0],
                                inputEvent = (prompt !== undefined && prompt.oninput !== undefined) ? 'input' : (prompt !== undefined && prompt.onpropertychange !== undefined) ? 'propertychange' : 'keyup';
                            return inputEvent;
                        },
                        value: function () {
                            return $prompt.val();
                        },
                        results: function () {
                            var results = $module.data(metadata.results);
                            return results;
                        },
                        result: function (value, results) {
                            var lookupFields = ['title', 'id'],
                                result = false;

                            value = (value !== undefined) ? value : module.get.value();
                            results = (results !== undefined) ? results : module.get.results();

                            if (settings.type === 'category') {
                                module.debug('Finding result that matches', value);
                                $.each(results, function (index, category) {
                                    if ($.isArray(category.results)) {
                                        result = module.search.object(value, category.results, lookupFields)[0];
                                        // don't continue searching if a result is found
                                        if (result)
                                            return false;
                                    }
                                });
                            } else {
                                module.debug('Finding result in results object', value);
                                result = module.search.object(value, results, lookupFields)[0];
                            }

                            return result || false;
                        },
                    },
                    select: {
                        firstResult: function () {
                            module.verbose('Selecting first result');
                            $result.first().addClass(className.active);
                        }
                    },
                    set: {
                        focus: function () {
                            $module.addClass(className.focus);
                        },
                        loading: function () {
                            $module.addClass(className.loading);
                        },
                        value: function (value) {
                            module.verbose('Setting search input value', value);
                            $prompt.val(value);
                        },
                        type: function (type) {
                            type = type || settings.type;
                            if (settings.type == 'category') {
                                $module.addClass(settings.type);
                            }
                        },
                        buttonPressed: function () {
                            $searchButton.addClass(className.pressed);
                        }
                    },
                    remove: {
                        loading: function () {
                            $module.removeClass(className.loading);
                        },
                        focus: function () {
                            $module.removeClass(className.focus);
                        },
                        buttonPressed: function () {
                            $searchButton.removeClass(className.pressed);
                        }
                    },
                    query: function (callback) {
                        callback = $.isFunction(callback) ? callback : function () {};
                        var searchTerm = module.get.value(),
                            cache = module.read.cache(searchTerm);

                        callback = callback || function () {};
                        if (module.has.minimumCharacters()) {
                            if (cache) {
                                module.debug('Reading result from cache', searchTerm);
                                module.save.results(cache.results);
                                module.addResults(cache.html);
                                module.inject.id(cache.results);
                                callback();
                            } else {
                                module.debug('Querying for', searchTerm);
                                if ($.isPlainObject(settings.source) || $.isArray(settings.source)) {
                                    module.search.local(searchTerm);
                                    callback();
                                } else if (module.can.useAPI()) {
                                    module.search.remote(searchTerm, callback);
                                } else {
                                    module.error(error.source);
                                    callback();
                                }
                            }
                            settings.onSearchQuery.call(element, searchTerm);
                        } else if(module.get.value() === '') {
                            module.clearResults();
                        } else
                            module.hideResults();
                    },
                    search: {
                        local: function (searchTerm) {
                            var
                                results = module.search.object(searchTerm, settings.content),
                                searchHTML
                            ;
                            module.set.loading();
                            module.save.results(results);
                            module.debug('Returned full local search results', results);
                            if (settings.maxResults > 0) {
                                module.debug('Using specified max results', results);
                                results = results.slice(0, settings.maxResults);
                            }
                            if (settings.type == 'category') {
                                results = module.create.categoryResults(results);
                            }
                            searchHTML = module.generateResults({
                                results: results
                            });
                            module.remove.loading();
                            module.addResults(searchHTML);
                            module.inject.id(results);
                            module.write.cache(searchTerm, {
                                html: searchHTML,
                                results: results
                            });
                        },
                        remote: function (searchTerm, callback) {
                            callback = $.isFunction(callback)
                                ? callback
                                : function () {
                                }
                            ;
                            if ($module.api('is loading')) {
                                $module.api('abort');
                            }
                            module.setup.api(searchTerm, callback);
                            $module
                                .api('query')
                            ;
                        },
                        object: function (searchTerm, source, searchFields) {
                            var
                                results = [],
                                exactResults = [],
                                fuzzyResults = [],
                                searchExp = searchTerm.toString().replace(regExp.escape, '\\$&'),
                                matchRegExp = new RegExp(regExp.beginsWith + searchExp, 'i'),

                                // avoid duplicates when pushing results
                                addResult = function (array, result) {
                                    var
                                        notResult = ($.inArray(result, results) == -1),
                                        notFuzzyResult = ($.inArray(result, fuzzyResults) == -1),
                                        notExactResults = ($.inArray(result, exactResults) == -1)
                                    ;
                                    if (notResult && notFuzzyResult && notExactResults) {
                                        array.push(result);
                                    }
                                }
                            ;
                            source = source || settings.source;
                            searchFields = (searchFields !== undefined)
                                ? searchFields
                                : settings.searchFields
                            ;

                            // search fields should be array to loop correctly
                            if (!$.isArray(searchFields)) {
                                searchFields = [searchFields];
                            }

                            // exit conditions if no source
                            if (source === undefined || source === false) {
                                module.error(error.source);
                                return [];
                            }
                            // iterate through search fields looking for matches
                            $.each(searchFields, function (index, field) {
                                $.each(source, function (label, content) {
                                    var
                                        fieldExists = (typeof content[field] == 'string')
                                    ;
                                    if (fieldExists) {
                                        if (content[field].search(matchRegExp) !== -1) {
                                            // content starts with value (first in results)
                                            addResult(results, content);
                                        } else if (settings.fullTextSearch === 'exact' && module.exactSearch(searchTerm, content[field])) {
                                            // content fuzzy matches (last in results)
                                            addResult(exactResults, content);
                                        } else if (settings.fullTextSearch == true && module.fuzzySearch(searchTerm, content[field])) {
                                            // content fuzzy matches (last in results)
                                            addResult(fuzzyResults, content);
                                        }
                                    }
                                });
                            });
                            $.merge(exactResults, fuzzyResults)
                            $.merge(results, exactResults);
                            return results;
                        }
                    },
                    exactSearch: function (query, term) {
                        query = query.toLowerCase();
                        term = term.toLowerCase();
                        if (term.indexOf(query) > -1) {
                            return true;
                        }
                        return false;
                    },
                    fuzzySearch: function (query, term) {
                        var
                            termLength = term.length,
                            queryLength = query.length
                        ;
                        if (typeof query !== 'string') {
                            return false;
                        }
                        query = query.toLowerCase();
                        term = term.toLowerCase();
                        if (queryLength > termLength) {
                            return false;
                        }
                        if (queryLength === termLength) {
                            return (query === term);
                        }
                        search: for (var characterIndex = 0, nextCharacterIndex = 0; characterIndex < queryLength; characterIndex++) {
                            var
                                queryCharacter = query.charCodeAt(characterIndex)
                            ;
                            while (nextCharacterIndex < termLength) {
                                if (term.charCodeAt(nextCharacterIndex++) === queryCharacter) {
                                    continue search;
                                }
                            }
                            return false;
                        }
                        return true;
                    },
                    parse: {
                        response: function (response, searchTerm) {
                            var
                                searchHTML = module.generateResults(response)
                            ;
                            module.verbose('Parsing server response', response);
                            if (response !== undefined) {
                                if (searchTerm !== undefined && response[fields.results] !== undefined) {
                                    module.addResults(searchHTML);
                                    module.inject.id(response[fields.results]);
                                    module.write.cache(searchTerm, {
                                        html: searchHTML,
                                        results: response[fields.results]
                                    });
                                    module.save.results(response[fields.results]);
                                }
                            }
                        }
                    },
                    cancel: {
                        query: function () {
                            if (module.can.useAPI()) {
                                $module.api('abort');
                            }
                        }
                    },
                    has: {
                        minimumCharacters: function () {
                            var searchTerm = module.get.value(),
                                numCharacters = searchTerm.length;

                            return (numCharacters >= settings.minCharacters);
                        },
                        results: function () {
                            if ($results.length === 0) {
                                return false;
                            }
                            var
                                html = $.trim($results.html())
                            ;
                            return html != '';
                        }
                    },
                    clear: {
                        cache: function (value) {
                            var
                                cache = $module.data(metadata.cache)
                            ;
                            if (!value) {
                                module.debug('Clearing cache', value);
                                $module.removeData(metadata.cache);
                            } else if (value && cache && cache[value]) {
                                module.debug('Removing value from cache', value);
                                delete cache[value];
                                $module.data(metadata.cache, cache);
                            }
                        }
                    },
                    read: {
                        cache: function (name) {
                            var
                                cache = $module.data(metadata.cache)
                            ;
                            if (settings.cache) {
                                module.verbose('Checking cache for generated html for query', name);
                                return (typeof cache == 'object') && (cache[name] !== undefined)
                                    ? cache[name]
                                    : false
                                    ;
                            }
                            return false;
                        }
                    },
                    create: {
                        categoryResults: function (results) {
                            var
                                categoryResults = {}
                            ;
                            $.each(results, function (index, result) {
                                if (!result.category) {
                                    return;
                                }
                                if (categoryResults[result.category] === undefined) {
                                    module.verbose('Creating new category of results', result.category);
                                    categoryResults[result.category] = {
                                        name: result.category,
                                        results: [result]
                                    }
                                } else {
                                    categoryResults[result.category].results.push(result);
                                }
                            });
                            return categoryResults;
                        },
                        id: function (resultIndex, categoryIndex) {
                            var
                                resultID = (resultIndex + 1), // not zero indexed
                                categoryID = (categoryIndex + 1),
                                firstCharCode,
                                letterID,
                                id
                            ;
                            if (categoryIndex !== undefined) {
                                // start char code for "A"
                                letterID = String.fromCharCode(97 + categoryIndex);
                                id = letterID + resultID;
                                module.verbose('Creating category result id', id);
                            } else {
                                id = resultID;
                                module.verbose('Creating result id', id);
                            }
                            return id;
                        },
                        results: function () {
                            if ($results.length === 0) {
                                $results = $('<div />')
                                    .addClass(className.results)
                                    .appendTo($module)
                                ;
                            }
                        }
                    },
                    inject: {
                        result: function (result, resultIndex, categoryIndex) {
                            module.verbose('Injecting result into results');
                            var
                                $selectedResult = (categoryIndex !== undefined)
                                    ? $results
                                        .children().eq(categoryIndex)
                                        .children(selector.results)
                                        .first()
                                        .children(selector.result)
                                        .eq(resultIndex)
                                    : $results
                                        .children(selector.result).eq(resultIndex)
                            ;
                            module.verbose('Injecting results metadata', $selectedResult);
                            $selectedResult
                                .data(metadata.result, result)
                            ;
                        },
                        id: function (results) {
                            module.debug('Injecting unique ids into results');
                            var
                                // since results may be object, we must use counters
                                categoryIndex = 0,
                                resultIndex = 0
                            ;
                            if (settings.type === 'category') {
                                // iterate through each category result
                                $.each(results, function (index, category) {
                                    resultIndex = 0;
                                    $.each(category.results, function (index, value) {
                                        var
                                            result = category.results[index]
                                        ;
                                        if (result.id === undefined) {
                                            result.id = module.create.id(resultIndex, categoryIndex);
                                        }
                                        module.inject.result(result, resultIndex, categoryIndex);
                                        resultIndex++;
                                    });
                                    categoryIndex++;
                                });
                            } else {
                                // top level
                                $.each(results, function (index, value) {
                                    var
                                        result = results[index]
                                    ;
                                    if (result.id === undefined) {
                                        result.id = module.create.id(resultIndex);
                                    }
                                    module.inject.result(result, resultIndex);
                                    resultIndex++;
                                });
                            }
                            return results;
                        }
                    },
                    save: {
                        results: function (results) {
                            module.verbose('Saving current search results to metadata', results);
                            $module.data(metadata.results, results);
                        }
                    },
                    write: {
                        cache: function (name, value) {
                            var
                                cache = ($module.data(metadata.cache) !== undefined)
                                    ? $module.data(metadata.cache)
                                    : {}
                            ;
                            if (settings.cache) {
                                module.verbose('Writing generated html to cache', name, value);
                                cache[name] = value;
                                $module
                                    .data(metadata.cache, cache)
                                ;
                            }
                        }
                    },
                    addResults: function (html) {
                        if ($.isFunction(settings.onResultsAdd)) {
                            if (settings.onResultsAdd.call($results, html) === false) {
                                module.debug('onResultsAdd callback cancelled default action');
                                return false;
                            }
                        }
                        if (html) {
                            $results.html(html);
                            module.refreshResults();
                            if (settings.selectFirstResult) {
                                module.select.firstResult();
                            }
                            module.showResults();
                        } else {
                            module.hideResults(function () {
                                $results.empty();
                            });
                        }
                    },
                    showResults: function (callback) {
                        callback = $.isFunction(callback) ? callback : function () {};
                        if (resultsDismissed)
                            return;

                        if (!module.is.visible() && module.has.results()) {
                            if (module.can.transition()) {
                                module.debug('Showing results with css animations');
                                $results.transition({
                                    animation: settings.transition + ' in',
                                    debug: settings.debug,
                                    verbose: settings.verbose,
                                    duration: settings.duration,
                                    onComplete: function () {
                                        callback();
                                    },
                                    queue: true
                                });
                            } else {
                                module.debug('Showing results with javascript');
                                $results.stop().fadeIn(settings.duration, settings.easing);
                            }
                            settings.onResultsOpen.call($results);
                        }
                    },
                    hideResults: function (callback) {
                        callback = $.isFunction(callback) ? callback : function () {};
                        if (module.is.visible()) {
                            if (module.can.transition()) {
                                module.debug('Hiding results with css animations');
                                $results.transition({
                                    animation: settings.transition + ' out',
                                    debug: settings.debug,
                                    verbose: settings.verbose,
                                    duration: settings.duration,
                                    onComplete: function () {
                                        callback();
                                    },
                                    queue: true
                                });
                            } else {
                                module.debug('Hiding results with javascript');
                                $results.stop().fadeOut(settings.duration, settings.easing);
                            }
                            settings.onResultsClose.call($results);
                        }
                    },
                    clearResults: function() {
                        module.hideResults(function () {
                            $results.empty();
                        });
                    },
                    generateResults: function (response) {
                        module.debug('Generating html from response', response);
                        var
                            template = settings.templates[settings.type],
                            isProperObject = ($.isPlainObject(response[fields.results]) && !$.isEmptyObject(response[fields.results])),
                            isProperArray = ($.isArray(response[fields.results]) && response[fields.results].length > 0),
                            html = ''
                        ;
                        if (isProperObject || isProperArray) {
                            if (settings.maxResults > 0) {
                                if (isProperObject) {
                                    if (settings.type == 'standard') {
                                        module.error(error.maxResults);
                                    }
                                } else {
                                    response[fields.results] = response[fields.results].slice(0, settings.maxResults);
                                }
                            }
                            if ($.isFunction(template)) {
                                html = template(response, fields);
                            } else {
                                module.error(error.noTemplate, false);
                            }
                        } else if (settings.showNoResults) {
                            html = module.displayMessage(error.noResults, 'empty');
                        }
                        settings.onResults.call(element, response);
                        return html;
                    },
                    displayMessage: function (text, type) {
                        type = type || 'standard';
                        module.debug('Displaying message', text, type);
                        module.addResults(settings.templates.message(text, type));
                        return settings.templates.message(text, type);
                    },
                    setting: function (name, value) {
                        if ($.isPlainObject(name)) {
                            $.extend(true, settings, name);
                        } else if (value !== undefined) {
                            settings[name] = value;
                        } else {
                            return settings[name];
                        }
                    },
                    internal: function (name, value) {
                        if ($.isPlainObject(name)) {
                            $.extend(true, module, name);
                        } else if (value !== undefined) {
                            module[name] = value;
                        } else {
                            return module[name];
                        }
                    },
                    debug: function () {
                        if (!settings.silent && settings.debug) {
                            if (settings.performance) {
                                module.performance.log(arguments);
                            } else {
                                module.debug = Function.prototype.bind.call(console.info, console, settings.name + ':');
                                module.debug.apply(console, arguments);
                            }
                        }
                    },
                    verbose: function () {
                        if (!settings.silent && settings.verbose && settings.debug) {
                            if (settings.performance) {
                                module.performance.log(arguments);
                            } else {
                                module.verbose = Function.prototype.bind.call(console.info, console, settings.name + ':');
                                module.verbose.apply(console, arguments);
                            }
                        }
                    },
                    error: function () {
                        if (!settings.silent) {
                            module.error = Function.prototype.bind.call(console.error, console, settings.name + ':');
                            module.error.apply(console, arguments);
                        }
                    },
                    performance: {
                        log: function (message) {
                            var
                                currentTime,
                                executionTime,
                                previousTime
                            ;
                            if (settings.performance) {
                                currentTime = new Date().getTime();
                                previousTime = time || currentTime;
                                executionTime = currentTime - previousTime;
                                time = currentTime;
                                performance.push({
                                    'Name': message[0],
                                    'Arguments': [].slice.call(message, 1) || '',
                                    'Element': element,
                                    'Execution Time': executionTime
                                });
                            }
                            clearTimeout(module.performance.timer);
                            module.performance.timer = setTimeout(module.performance.display, 500);
                        },
                        display: function () {
                            var
                                title = settings.name + ':',
                                totalTime = 0
                            ;
                            time = false;
                            clearTimeout(module.performance.timer);
                            $.each(performance, function (index, data) {
                                totalTime += data['Execution Time'];
                            });
                            title += ' ' + totalTime + 'ms';
                            if (moduleSelector) {
                                title += ' \'' + moduleSelector + '\'';
                            }
                            if ($allModules.length > 1) {
                                title += ' ' + '(' + $allModules.length + ')';
                            }
                            if ((console.group !== undefined || console.table !== undefined) && performance.length > 0) {
                                console.groupCollapsed(title);
                                if (console.table) {
                                    console.table(performance);
                                } else {
                                    $.each(performance, function (index, data) {
                                        console.log(data['Name'] + ': ' + data['Execution Time'] + 'ms');
                                    });
                                }
                                console.groupEnd();
                            }
                            performance = [];
                        }
                    },
                    invoke: function (query, passedArguments, context) {
                        var
                            object = instance,
                            maxDepth,
                            found,
                            response
                        ;
                        passedArguments = passedArguments || queryArguments;
                        context = element || context;
                        if (typeof query == 'string' && object !== undefined) {
                            query = query.split(/[\. ]/);
                            maxDepth = query.length - 1;
                            $.each(query, function (depth, value) {
                                var camelCaseValue = (depth != maxDepth)
                                    ? value + query[depth + 1].charAt(0).toUpperCase() + query[depth + 1].slice(1)
                                    : query
                                ;
                                if ($.isPlainObject(object[camelCaseValue]) && (depth != maxDepth)) {
                                    object = object[camelCaseValue];
                                } else if (object[camelCaseValue] !== undefined) {
                                    found = object[camelCaseValue];
                                    return false;
                                } else if ($.isPlainObject(object[value]) && (depth != maxDepth)) {
                                    object = object[value];
                                } else if (object[value] !== undefined) {
                                    found = object[value];
                                    return false;
                                } else {
                                    return false;
                                }
                            });
                        }
                        if ($.isFunction(found)) {
                            response = found.apply(context, passedArguments);
                        } else if (found !== undefined) {
                            response = found;
                        }
                        if ($.isArray(returnedValue)) {
                            returnedValue.push(response);
                        } else if (returnedValue !== undefined) {
                            returnedValue = [returnedValue, response];
                        } else if (response !== undefined) {
                            returnedValue = response;
                        }
                        return found;
                    }
                };
                if (methodInvoked) {
                    if (instance === undefined) {
                        module.initialize();
                    }
                    module.invoke(query);
                } else {
                    if (instance !== undefined) {
                        instance.invoke('destroy');
                    }
                    module.initialize();
                }
            });

        return (returnedValue !== undefined) ? returnedValue : this;
    };

    $.fn.search.settings = {
        name: 'Search',
        namespace: 'search',
        silent: false,
        debug: false,
        verbose: false,
        performance: true,
        // template to use (specified in settings.templates)
        type: 'standard',
        // minimum characters required to search
        minCharacters: 1,
        // whether to select first result after searching automatically
        selectFirstResult: false,
        // API config
        apiSettings: false,
        // object to search
        source: false,
        // Whether search should query current term on focus
        searchOnFocus: true,
        // fields to search
        searchFields: [
            'title',
            'description'
        ],
        // field to display in standard results template
        displayField: '',
        // search anywhere in value (set to 'exact' to require exact matches
        fullTextSearch: 'exact',
        // whether to add events to prompt automatically
        automatic: true,
        // delay before hiding menu after blur
        hideDelay: 0,
        // delay before searching
        searchDelay: 200,
        // maximum results returned from search
        maxResults: 5,
        // whether to store lookups in local cache
        cache: true,
        // whether no results errors should be shown
        showNoResults: false,
        // transition settings
        transition: 'scale',
        duration: 200,
        easing: 'easeOutExpo',
        // callbacks
        onSelect: false,
        onResultsAdd: false,
        onSearchQuery: function (query) {
        },
        onResults: function (response) {
        },
        onResultsOpen: function () {
        },
        onResultsClose: function () {
        },
        className: {
            animating: 'animating',
            active: 'active',
            empty: 'empty',
            focus: 'focus',
            hidden: 'hidden',
            loading: 'compare-loading',
            results: 'searched-result-wrapper',
            pressed: 'down'
        },
        error: {
            source: 'Cannot search. No source used, and Semantic API module was not included',
            noResults: 'Your search returned no results',
            logging: 'Error in debug logging, exiting.',
            noEndpoint: 'No search endpoint was specified',
            noTemplate: 'A valid template name was not specified.',
            oldSearchSyntax: 'searchFullText setting has been renamed fullTextSearch for consistency, please adjust your settings.',
            serverError: 'There was an issue querying the server.',
            maxResults: 'Results must be an array to use maxResults setting',
            method: 'The method you called is not defined.'
        },
        metadata: {
            cache: 'cache',
            results: 'results',
            result: 'result'
        },
        regExp: {
            escape: /[\-\[\]\/\{\}\(\)\*\+\?\.\\\^\$\|]/g,
            beginsWith: '(?:\s|^)'
        },
        // maps api response attributes to internal representation
        fields: {
            image: 'image',       // result image
            results: 'results',     // array of results (standard)
            title: 'name',        // result title
            url: 'url',         // result url
            average: 'average',
            total_reviews: 'total_reviews'
        },
        selector: {
            prompt: '.ajax-search-field',
            searchButton : '.search.button',
            results: '.searched-result-wrapper',
            message: '.searched-result-wrapper > .message',
            result: '.searched-software',
            title: '.searched-software-name'
        },
        templates: {
            escape: function (string) {
                let
                    badChars = /[&<>"'`]/g,
                    shouldEscape = /[&<>"'`]/,
                    escape = {
                        "&": "&amp;",
                        "<": "&lt;",
                        ">": "&gt;",
                        '"': "&quot;",
                        "'": "&#x27;",
                        "`": "&#x60;"
                    },
                    escapedChar = function (chr) {
                        return escape[chr];
                    }
                ;
                if (shouldEscape.test(string)) {
                    return string.replace(badChars, escapedChar);
                }
                return string;
            },
            message: function (message, type) {
                let html = '';
                if (message !== undefined && type !== undefined) {
                    html += '<div class="message ' + type + '">';
                    // message type
                    if (type == 'empty') {
                        html += '<div class="header">No Results</div class="header">'
                            + '<div class="description">' + message + '</div class="description">';
                    } else {
                        html += '<div class="description">' + message + '</div>';
                    }
                    html += '</div>';
                }
                return html;
            },
            standard: function (response, fields) {

                let html = '';

                if (response[fields.results] !== undefined) {

                    $.each(response[fields.results], function (index, result) {

                        if (result[fields.url])
                            html += '<a class="searched-software" href="' + result[fields.url] + '">';
                        else
                            html += '<a class="searched-software">';

                        html += '<div class="product-wrapper">';
                        html += '<div class="product-logo">';

                        if (result[fields.title] !== undefined)
                            html += ' <img data-src="' + result[fields.image] + '" class="lazy" alt="' + result[fields.title] + '" width="100%" height="100%">'
                        else
                            html += ' <img data-src="' + result[fields.image] + '" class="lazy" width="100%" height="100%">'

                        html += '</div>';
                        html += '<div class="product-information">';
                        if (result[fields.title] !== undefined)
                            html += '<h3 class="product-title custom_tooltip" data-content="<i>' + result[fields.title] + '</i>" data-container="body">' + result[fields.title] + '</h3>'
                        html += '<div class="product-review-wrapper">';
                        if (result[fields.average] !== undefined) {
                            var average = parseFloat(result[fields.average].toFixed(2)),
                                fraction = (average * 100) / 5;
                            html += '<div class="star-container small-star"><span class="profile-star"></span><span class="fstar" style="width:' + fraction + '%"></span></div>';
                            html += '<div class="review-rating">' + average + '</div>';
                        }
                        html += '</div>';
                        html += '</div>';
                        html += '</div>';
                        html += '</a>';
                    });

                    return html;
                }
                return false;
            }
        }
    };
})(jQuery, window, document);

/*!
 * # Semantic UI 2.4.2 - Transition
 * http://github.com/semantic-org/semantic-ui/
 *
 *
 * Released under the MIT license
 * http://opensource.org/licenses/MIT
 *
 */
;(function ($, window, document, undefined) {
    'use strict';
    window = (typeof window != 'undefined' && window.Math == Math) ? window : (typeof self != 'undefined' && self.Math == Math) ? self : Function('return this')();

    $.fn.transition = function () {
        var
            $allModules = $(this),
            moduleSelector = $allModules.selector || '',
            time = new Date().getTime(),
            performance = [],
            moduleArguments = arguments,
            query = moduleArguments[0],
            queryArguments = [].slice.call(arguments, 1),
            methodInvoked = (typeof query === 'string'),
            requestAnimationFrame = window.requestAnimationFrame
                || window.mozRequestAnimationFrame
                || window.webkitRequestAnimationFrame
                || window.msRequestAnimationFrame
                || function (callback) {
                    setTimeout(callback, 0);
                },
            returnedValue;

        $allModules.each(function (index) {
                var $module = $(this),
                    element = this,
                    settings,
                    instance,
                    error,
                    className,
                    metadata,
                    animationEnd,
                    animationName,
                    namespace,
                    moduleNamespace,
                    eventNamespace,
                    module;

                module = {
                    initialize: function () {

                        // get full settings
                        settings = module.get.settings.apply(element, moduleArguments);

                        // shorthand
                        className = settings.className;
                        error = settings.error;
                        metadata = settings.metadata;

                        // define namespace
                        eventNamespace = '.' + settings.namespace;
                        moduleNamespace = 'module-' + settings.namespace;
                        instance = $module.data(moduleNamespace) || module;

                        // get vendor specific events
                        animationEnd = module.get.animationEndEvent();

                        if (methodInvoked) {
                            methodInvoked = module.invoke(query);
                        }

                        // method not invoked, lets run an animation
                        if (methodInvoked === false) {
                            module.verbose('Converted arguments into settings object', settings);
                            if (settings.interval) {
                                module.delay(settings.animate);
                            } else {
                                module.animate();
                            }
                            module.instantiate();
                        }
                    },
                    instantiate: function () {
                        module.verbose('Storing instance of module', module);
                        instance = module;
                        $module
                            .data(moduleNamespace, instance)
                        ;
                    },
                    destroy: function () {
                        module.verbose('Destroying previous module for', element);
                        $module
                            .removeData(moduleNamespace)
                        ;
                    },
                    refresh: function () {
                        module.verbose('Refreshing display type on next animation');
                        delete module.displayType;
                    },
                    forceRepaint: function () {
                        module.verbose('Forcing element repaint');
                        var
                            $parentElement = $module.parent(),
                            $nextElement = $module.next()
                        ;
                        if ($nextElement.length === 0) {
                            $module.detach().appendTo($parentElement);
                        } else {
                            $module.detach().insertBefore($nextElement);
                        }
                    },
                    repaint: function () {
                        module.verbose('Repainting element');
                        var
                            fakeAssignment = element.offsetWidth
                        ;
                    },
                    delay: function (interval) {
                        var
                            direction = module.get.animationDirection(),
                            shouldReverse,
                            delay
                        ;
                        if (!direction) {
                            direction = module.can.transition()
                                ? module.get.direction()
                                : 'static'
                            ;
                        }
                        interval = (interval !== undefined)
                            ? interval
                            : settings.interval
                        ;
                        shouldReverse = (settings.reverse == 'auto' && direction == className.outward);
                        delay = (shouldReverse || settings.reverse == true)
                            ? ($allModules.length - index) * settings.interval
                            : index * settings.interval
                        ;
                        module.debug('Delaying animation by', delay);
                        setTimeout(module.animate, delay);
                    },
                    animate: function (overrideSettings) {
                        settings = overrideSettings || settings;
                        if (!module.is.supported()) {
                            module.error(error.support);
                            return false;
                        }
                        module.debug('Preparing animation', settings.animation);
                        if (module.is.animating()) {
                            if (settings.queue) {
                                if (!settings.allowRepeats && module.has.direction() && module.is.occurring() && module.queuing !== true) {
                                    module.debug('Animation is currently occurring, preventing queueing same animation', settings.animation);
                                } else {
                                    module.queue(settings.animation);
                                }
                                return false;
                            } else if (!settings.allowRepeats && module.is.occurring()) {
                                module.debug('Animation is already occurring, will not execute repeated animation', settings.animation);
                                return false;
                            } else {
                                module.debug('New animation started, completing previous early', settings.animation);
                                instance.complete();
                            }
                        }
                        if (module.can.animate()) {
                            module.set.animating(settings.animation);
                        } else {
                            module.error(error.noAnimation, settings.animation, element);
                        }
                    },
                    reset: function () {
                        module.debug('Resetting animation to beginning conditions');
                        module.remove.animationCallbacks();
                        module.restore.conditions();
                        module.remove.animating();
                    },
                    queue: function (animation) {
                        module.debug('Queueing animation of', animation);
                        module.queuing = true;
                        $module
                            .one(animationEnd + '.queue' + eventNamespace, function () {
                                module.queuing = false;
                                module.repaint();
                                module.animate.apply(this, settings);
                            })
                        ;
                    },
                    complete: function (event) {
                        module.debug('Animation complete', settings.animation);
                        module.remove.completeCallback();
                        module.remove.failSafe();
                        if (!module.is.looping()) {
                            if (module.is.outward()) {
                                module.verbose('Animation is outward, hiding element');
                                module.restore.conditions();
                                module.hide();
                            } else if (module.is.inward()) {
                                module.verbose('Animation is outward, showing element');
                                module.restore.conditions();
                                module.show();
                            } else {
                                module.verbose('Static animation completed');
                                module.restore.conditions();
                                settings.onComplete.call(element);
                            }
                        }
                    },
                    force: {
                        visible: function () {
                            var
                                style = $module.attr('style'),
                                userStyle = module.get.userStyle(),
                                displayType = module.get.displayType(),
                                overrideStyle = userStyle + 'display: ' + displayType + ' !important;',
                                currentDisplay = $module.css('display'),
                                emptyStyle = (style === undefined || style === '')
                            ;
                            if (currentDisplay !== displayType) {
                                module.verbose('Overriding default display to show element', displayType);
                                $module
                                    .attr('style', overrideStyle)
                                ;
                            } else if (emptyStyle) {
                                $module.removeAttr('style');
                            }
                        },
                        hidden: function () {
                            var
                                style = $module.attr('style'),
                                currentDisplay = $module.css('display'),
                                emptyStyle = (style === undefined || style === '')
                            ;
                            if (currentDisplay !== 'none' && !module.is.hidden()) {
                                module.verbose('Overriding default display to hide element');
                                $module
                                    .css('display', 'none')
                                ;
                            } else if (emptyStyle) {
                                $module
                                    .removeAttr('style')
                                ;
                            }
                        }
                    },
                    has: {
                        direction: function (animation) {
                            var
                                hasDirection = false
                            ;
                            animation = animation || settings.animation;
                            if (typeof animation === 'string') {
                                animation = animation.split(' ');
                                $.each(animation, function (index, word) {
                                    if (word === className.inward || word === className.outward) {
                                        hasDirection = true;
                                    }
                                });
                            }
                            return hasDirection;
                        },
                        inlineDisplay: function () {
                            var
                                style = $module.attr('style') || ''
                            ;
                            return $.isArray(style.match(/display.*?;/, ''));
                        }
                    },
                    set: {
                        animating: function (animation) {
                            var
                                animationClass,
                                direction
                            ;
                            // remove previous callbacks
                            module.remove.completeCallback();

                            // determine exact animation
                            animation = animation || settings.animation;
                            animationClass = module.get.animationClass(animation);

                            // save animation class in cache to restore class names
                            module.save.animation(animationClass);

                            // override display if necessary so animation appears visibly
                            module.force.visible();

                            module.remove.hidden();
                            module.remove.direction();

                            module.start.animation(animationClass);

                        },
                        duration: function (animationName, duration) {
                            duration = duration || settings.duration;
                            duration = (typeof duration == 'number')
                                ? duration + 'ms'
                                : duration
                            ;
                            if (duration || duration === 0) {
                                module.verbose('Setting animation duration', duration);
                                $module
                                    .css({
                                        'animation-duration': duration
                                    })
                                ;
                            }
                        },
                        direction: function (direction) {
                            direction = direction || module.get.direction();
                            if (direction == className.inward) {
                                module.set.inward();
                            } else {
                                module.set.outward();
                            }
                        },
                        looping: function () {
                            module.debug('Transition set to loop');
                            $module
                                .addClass(className.looping)
                            ;
                        },
                        hidden: function () {
                            $module
                                .addClass(className.transition)
                                .addClass(className.hidden)
                            ;
                        },
                        inward: function () {
                            module.debug('Setting direction to inward');
                            $module
                                .removeClass(className.outward)
                                .addClass(className.inward)
                            ;
                        },
                        outward: function () {
                            module.debug('Setting direction to outward');
                            $module
                                .removeClass(className.inward)
                                .addClass(className.outward)
                            ;
                        },
                        visible: function () {
                            $module
                                .addClass(className.transition)
                                .addClass(className.visible)
                            ;
                        }
                    },
                    start: {
                        animation: function (animationClass) {
                            animationClass = animationClass || module.get.animationClass();
                            module.debug('Starting tween', animationClass);
                            $module
                                .addClass(animationClass)
                                .one(animationEnd + '.complete' + eventNamespace, module.complete)
                            ;
                            if (settings.useFailSafe) {
                                module.add.failSafe();
                            }
                            module.set.duration(settings.duration);
                            settings.onStart.call(element);
                        }
                    },
                    save: {
                        animation: function (animation) {
                            if (!module.cache) {
                                module.cache = {};
                            }
                            module.cache.animation = animation;
                        },
                        displayType: function (displayType) {
                            if (displayType !== 'none') {
                                $module.data(metadata.displayType, displayType);
                            }
                        },
                        transitionExists: function (animation, exists) {
                            $.fn.transition.exists[animation] = exists;
                            module.verbose('Saving existence of transition', animation, exists);
                        }
                    },
                    restore: {
                        conditions: function () {
                            var
                                animation = module.get.currentAnimation()
                            ;
                            if (animation) {
                                $module
                                    .removeClass(animation)
                                ;
                                module.verbose('Removing animation class', module.cache);
                            }
                            module.remove.duration();
                        }
                    },
                    add: {
                        failSafe: function () {
                            var
                                duration = module.get.duration()
                            ;
                            module.timer = setTimeout(function () {
                                $module.triggerHandler(animationEnd);
                            }, duration + settings.failSafeDelay);
                            module.verbose('Adding fail safe timer', module.timer);
                        }
                    },
                    remove: {
                        animating: function () {
                            $module.removeClass(className.animating);
                        },
                        animationCallbacks: function () {
                            module.remove.queueCallback();
                            module.remove.completeCallback();
                        },
                        queueCallback: function () {
                            $module.off('.queue' + eventNamespace);
                        },
                        completeCallback: function () {
                            $module.off('.complete' + eventNamespace);
                        },
                        display: function () {
                            $module.css('display', '');
                        },
                        direction: function () {
                            $module
                                .removeClass(className.inward)
                                .removeClass(className.outward)
                            ;
                        },
                        duration: function () {
                            $module
                                .css('animation-duration', '')
                            ;
                        },
                        failSafe: function () {
                            module.verbose('Removing fail safe timer', module.timer);
                            if (module.timer) {
                                clearTimeout(module.timer);
                            }
                        },
                        hidden: function () {
                            $module.removeClass(className.hidden);
                        },
                        visible: function () {
                            $module.removeClass(className.visible);
                        },
                        looping: function () {
                            module.debug('Transitions are no longer looping');
                            if (module.is.looping()) {
                                module.reset();
                                $module
                                    .removeClass(className.looping)
                                ;
                            }
                        },
                        transition: function () {
                            $module
                                .removeClass(className.visible)
                                .removeClass(className.hidden)
                            ;
                        }
                    },
                    get: {
                        settings: function (animation, duration, onComplete) {
                            // single settings object
                            if (typeof animation == 'object') {
                                return $.extend(true, {}, $.fn.transition.settings, animation);
                            }
                            // all arguments provided
                            else if (typeof onComplete == 'function') {
                                return $.extend({}, $.fn.transition.settings, {
                                    animation: animation,
                                    onComplete: onComplete,
                                    duration: duration
                                });
                            }
                            // only duration provided
                            else if (typeof duration == 'string' || typeof duration == 'number') {
                                return $.extend({}, $.fn.transition.settings, {
                                    animation: animation,
                                    duration: duration
                                });
                            }
                            // duration is actually settings object
                            else if (typeof duration == 'object') {
                                return $.extend({}, $.fn.transition.settings, duration, {
                                    animation: animation
                                });
                            }
                            // duration is actually callback
                            else if (typeof duration == 'function') {
                                return $.extend({}, $.fn.transition.settings, {
                                    animation: animation,
                                    onComplete: duration
                                });
                            }
                            // only animation provided
                            else {
                                return $.extend({}, $.fn.transition.settings, {
                                    animation: animation
                                });
                            }
                        },
                        animationClass: function (animation) {
                            var
                                animationClass = animation || settings.animation,
                                directionClass = (module.can.transition() && !module.has.direction())
                                    ? module.get.direction() + ' '
                                    : ''
                            ;
                            return className.animating + ' '
                                + className.transition + ' '
                                + directionClass
                                + animationClass
                                ;
                        },
                        currentAnimation: function () {
                            return (module.cache && module.cache.animation !== undefined)
                                ? module.cache.animation
                                : false
                                ;
                        },
                        currentDirection: function () {
                            return module.is.inward()
                                ? className.inward
                                : className.outward
                                ;
                        },
                        direction: function () {
                            return module.is.hidden() || !module.is.visible()
                                ? className.inward
                                : className.outward
                                ;
                        },
                        animationDirection: function (animation) {
                            var
                                direction
                            ;
                            animation = animation || settings.animation;
                            if (typeof animation === 'string') {
                                animation = animation.split(' ');
                                // search animation name for out/in class
                                $.each(animation, function (index, word) {
                                    if (word === className.inward) {
                                        direction = className.inward;
                                    } else if (word === className.outward) {
                                        direction = className.outward;
                                    }
                                });
                            }
                            // return found direction
                            if (direction) {
                                return direction;
                            }
                            return false;
                        },
                        duration: function (duration) {
                            duration = duration || settings.duration;
                            if (duration === false) {
                                duration = $module.css('animation-duration') || 0;
                            }
                            return (typeof duration === 'string')
                                ? (duration.indexOf('ms') > -1)
                                    ? parseFloat(duration)
                                    : parseFloat(duration) * 1000
                                : duration
                                ;
                        },
                        displayType: function (shouldDetermine) {
                            shouldDetermine = (shouldDetermine !== undefined)
                                ? shouldDetermine
                                : true
                            ;
                            if (settings.displayType) {
                                return settings.displayType;
                            }
                            if (shouldDetermine && $module.data(metadata.displayType) === undefined) {
                                // create fake element to determine display state
                                module.can.transition(true);
                            }
                            return $module.data(metadata.displayType);
                        },
                        userStyle: function (style) {
                            style = style || $module.attr('style') || '';
                            return style.replace(/display.*?;/, '');
                        },
                        transitionExists: function (animation) {
                            return $.fn.transition.exists[animation];
                        },
                        animationStartEvent: function () {
                            var
                                element = document.createElement('div'),
                                animations = {
                                    'animation': 'animationstart',
                                    'OAnimation': 'oAnimationStart',
                                    'MozAnimation': 'mozAnimationStart',
                                    'WebkitAnimation': 'webkitAnimationStart'
                                },
                                animation
                            ;
                            for (animation in animations) {
                                if (element.style[animation] !== undefined) {
                                    return animations[animation];
                                }
                            }
                            return false;
                        },
                        animationEndEvent: function () {
                            var
                                element = document.createElement('div'),
                                animations = {
                                    'animation': 'animationend',
                                    'OAnimation': 'oAnimationEnd',
                                    'MozAnimation': 'mozAnimationEnd',
                                    'WebkitAnimation': 'webkitAnimationEnd'
                                },
                                animation
                            ;
                            for (animation in animations) {
                                if (element.style[animation] !== undefined) {
                                    return animations[animation];
                                }
                            }
                            return false;
                        }
                    },
                    can: {
                        transition: function (forced) {
                            var
                                animation = settings.animation,
                                transitionExists = module.get.transitionExists(animation),
                                displayType = module.get.displayType(false),
                                elementClass,
                                tagName,
                                $clone,
                                currentAnimation,
                                inAnimation,
                                directionExists
                            ;
                            if (transitionExists === undefined || forced) {
                                module.verbose('Determining whether animation exists');
                                elementClass = $module.attr('class');
                                tagName = $module.prop('tagName');

                                $clone = $('<' + tagName + ' />').addClass(elementClass).insertAfter($module);
                                currentAnimation = $clone
                                    .addClass(animation)
                                    .removeClass(className.inward)
                                    .removeClass(className.outward)
                                    .addClass(className.animating)
                                    .addClass(className.transition)
                                    .css('animationName')
                                ;
                                inAnimation = $clone
                                    .addClass(className.inward)
                                    .css('animationName')
                                ;
                                if (!displayType) {
                                    displayType = $clone
                                        .attr('class', elementClass)
                                        .removeAttr('style')
                                        .removeClass(className.hidden)
                                        .removeClass(className.visible)
                                        .show()
                                        .css('display')
                                    ;
                                    module.verbose('Determining final display state', displayType);
                                    module.save.displayType(displayType);
                                }

                                $clone.remove();
                                if (currentAnimation != inAnimation) {
                                    module.debug('Direction exists for animation', animation);
                                    directionExists = true;
                                } else if (currentAnimation == 'none' || !currentAnimation) {
                                    module.debug('No animation defined in css', animation);
                                    return;
                                } else {
                                    module.debug('Static animation found', animation, displayType);
                                    directionExists = false;
                                }
                                module.save.transitionExists(animation, directionExists);
                            }
                            return (transitionExists !== undefined)
                                ? transitionExists
                                : directionExists
                                ;
                        },
                        animate: function () {
                            // can transition does not return a value if animation does not exist
                            return (module.can.transition() !== undefined);
                        }
                    },
                    is: {
                        animating: function () {
                            return $module.hasClass(className.animating);
                        },
                        inward: function () {
                            return $module.hasClass(className.inward);
                        },
                        outward: function () {
                            return $module.hasClass(className.outward);
                        },
                        looping: function () {
                            return $module.hasClass(className.looping);
                        },
                        occurring: function (animation) {
                            animation = animation || settings.animation;
                            animation = '.' + animation.replace(' ', '.');
                            return ($module.filter(animation).length > 0);
                        },
                        visible: function () {
                            return $module.is(':visible');
                        },
                        hidden: function () {
                            return $module.css('visibility') === 'hidden';
                        },
                        supported: function () {
                            return (animationEnd !== false);
                        }
                    },
                    hide: function () {
                        module.verbose('Hiding element');
                        if (module.is.animating()) {
                            module.reset();
                        }
                        element.blur(); // IE will trigger focus change if element is not blurred before hiding
                        module.remove.display();
                        module.remove.visible();
                        module.set.hidden();
                        module.force.hidden();
                        settings.onHide.call(element);
                        settings.onComplete.call(element);
                        // module.repaint();
                    },
                    show: function (display) {
                        module.verbose('Showing element', display);
                        module.remove.hidden();
                        module.set.visible();
                        module.force.visible();
                        settings.onShow.call(element);
                        settings.onComplete.call(element);
                        // module.repaint();
                    },
                    toggle: function () {
                        if (module.is.visible()) {
                            module.hide();
                        } else {
                            module.show();
                        }
                    },
                    stop: function () {
                        module.debug('Stopping current animation');
                        $module.triggerHandler(animationEnd);
                    },
                    stopAll: function () {
                        module.debug('Stopping all animation');
                        module.remove.queueCallback();
                        $module.triggerHandler(animationEnd);
                    },
                    clear: {
                        queue: function () {
                            module.debug('Clearing animation queue');
                            module.remove.queueCallback();
                        }
                    },
                    enable: function () {
                        module.verbose('Starting animation');
                        $module.removeClass(className.disabled);
                    },
                    disable: function () {
                        module.debug('Stopping animation');
                        $module.addClass(className.disabled);
                    },
                    setting: function (name, value) {
                        module.debug('Changing setting', name, value);
                        if ($.isPlainObject(name)) {
                            $.extend(true, settings, name);
                        } else if (value !== undefined) {
                            if ($.isPlainObject(settings[name])) {
                                $.extend(true, settings[name], value);
                            } else {
                                settings[name] = value;
                            }
                        } else {
                            return settings[name];
                        }
                    },
                    internal: function (name, value) {
                        if ($.isPlainObject(name)) {
                            $.extend(true, module, name);
                        } else if (value !== undefined) {
                            module[name] = value;
                        } else {
                            return module[name];
                        }
                    },
                    debug: function () {
                        if (!settings.silent && settings.debug) {
                            if (settings.performance) {
                                module.performance.log(arguments);
                            } else {
                                module.debug = Function.prototype.bind.call(console.info, console, settings.name + ':');
                                module.debug.apply(console, arguments);
                            }
                        }
                    },
                    verbose: function () {
                        if (!settings.silent && settings.verbose && settings.debug) {
                            if (settings.performance) {
                                module.performance.log(arguments);
                            } else {
                                module.verbose = Function.prototype.bind.call(console.info, console, settings.name + ':');
                                module.verbose.apply(console, arguments);
                            }
                        }
                    },
                    error: function () {
                        if (!settings.silent) {
                            module.error = Function.prototype.bind.call(console.error, console, settings.name + ':');
                            module.error.apply(console, arguments);
                        }
                    },
                    performance: {
                        log: function (message) {
                            var
                                currentTime,
                                executionTime,
                                previousTime
                            ;
                            if (settings.performance) {
                                currentTime = new Date().getTime();
                                previousTime = time || currentTime;
                                executionTime = currentTime - previousTime;
                                time = currentTime;
                                performance.push({
                                    'Name': message[0],
                                    'Arguments': [].slice.call(message, 1) || '',
                                    'Element': element,
                                    'Execution Time': executionTime
                                });
                            }
                            clearTimeout(module.performance.timer);
                            module.performance.timer = setTimeout(module.performance.display, 500);
                        },
                        display: function () {
                            var
                                title = settings.name + ':',
                                totalTime = 0
                            ;
                            time = false;
                            clearTimeout(module.performance.timer);
                            $.each(performance, function (index, data) {
                                totalTime += data['Execution Time'];
                            });
                            title += ' ' + totalTime + 'ms';
                            if (moduleSelector) {
                                title += ' \'' + moduleSelector + '\'';
                            }
                            if ($allModules.length > 1) {
                                title += ' ' + '(' + $allModules.length + ')';
                            }
                            if ((console.group !== undefined || console.table !== undefined) && performance.length > 0) {
                                console.groupCollapsed(title);
                                if (console.table) {
                                    console.table(performance);
                                } else {
                                    $.each(performance, function (index, data) {
                                        console.log(data['Name'] + ': ' + data['Execution Time'] + 'ms');
                                    });
                                }
                                console.groupEnd();
                            }
                            performance = [];
                        }
                    },
                    // modified for transition to return invoke success
                    invoke: function (query, passedArguments, context) {
                        var object = instance,
                            maxDepth,
                            found,
                            response;

                        passedArguments = passedArguments || queryArguments;
                        context = element || context;
                        if (typeof query == 'string' && object !== undefined) {
                            query = query.split(/[\. ]/);
                            maxDepth = query.length - 1;
                            $.each(query, function (depth, value) {
                                var camelCaseValue = (depth != maxDepth)
                                    ? value + query[depth + 1].charAt(0).toUpperCase() + query[depth + 1].slice(1)
                                    : query
                                ;
                                if ($.isPlainObject(object[camelCaseValue]) && (depth != maxDepth)) {
                                    object = object[camelCaseValue];
                                } else if (object[camelCaseValue] !== undefined) {
                                    found = object[camelCaseValue];
                                    return false;
                                } else if ($.isPlainObject(object[value]) && (depth != maxDepth)) {
                                    object = object[value];
                                } else if (object[value] !== undefined) {
                                    found = object[value];
                                    return false;
                                } else {
                                    return false;
                                }
                            });
                        }

                        if ($.isFunction(found))
                            response = found.apply(context, passedArguments);
                        else if (found !== undefined)
                            response = found;

                        if ($.isArray(returnedValue))
                            returnedValue.push(response);
                        else if (returnedValue !== undefined)
                            returnedValue = [returnedValue, response];
                        else if (response !== undefined)
                            returnedValue = response;

                        return (found !== undefined) ? found : false;
                    }
                };
                module.initialize();
            });
        return (returnedValue !== undefined) ? returnedValue : this;
    };

    // Records if CSS transition is available
    $.fn.transition.exists = {};
    $.fn.transition.settings = {

        // module info
        name: 'Transition',

        // hide all output from this component regardless of other settings
        silent: false,

        // debug content outputted to console
        debug: false,

        // verbose debug output
        verbose: false,

        // performance data output
        performance: true,

        // event namespace
        namespace: 'transition',

        // delay between animations in group
        interval: 0,

        // whether group animations should be reversed
        reverse: 'auto',

        // animation callback event
        onStart: function () {
        },
        onComplete: function () {
        },
        onShow: function () {
        },
        onHide: function () {
        },

        // whether timeout should be used to ensure callback fires in cases animationend does not
        useFailSafe: true,

        // delay in ms for fail safe
        failSafeDelay: 100,

        // whether EXACT animation can occur twice in a row
        allowRepeats: false,

        // Override final display type on visible
        displayType: false,

        // animation duration
        animation: 'fade',
        duration: false,

        // new animations will occur after previous ones
        queue: true,

        metadata: {
            displayType: 'display'
        },

        className: {
            animating: 'animating',
            disabled: 'disabled',
            hidden: 'hidden',
            inward: 'in',
            loading: 'loading',
            looping: 'looping',
            outward: 'out',
            transition: 'transition',
            visible: 'visible'
        },

        // possible errors
        error: {
            noAnimation: 'Element is no longer attached to DOM. Unable to animate.  Use silent setting to surpress this warning in production.',
            repeated: 'That animation is already occurring, cancelling repeated animation',
            method: 'The method you called is not defined',
            support: 'This browser does not support CSS animations'
        }

    };
})(jQuery, window, document);

/*!
 * # Semantic UI 2.4.2 - API
 * http://github.com/semantic-org/semantic-ui/
 *
 *
 * Released under the MIT license
 * http://opensource.org/licenses/MIT
 *
 */
;(function ($, window, document, undefined) {
    'use strict';
    window = (typeof window != 'undefined' && window.Math == Math) ? window : (typeof self != 'undefined' && self.Math == Math) ? self : Function('return this')();

    $.api = $.fn.api = function (parameters) {

        let $allModules = $.isFunction(this) ? $(window) : $(this),
            moduleSelector = $allModules.selector || '',
            time = new Date().getTime(),
            performance = [],
            query = arguments[0],
            methodInvoked = (typeof query == 'string'),
            queryArguments = [].slice.call(arguments, 1),
            returnedValue;

        $allModules.each(function () {

            let settings = ($.isPlainObject(parameters)) ? $.extend(true, {}, $.fn.api.settings, parameters) : $.extend({}, $.fn.api.settings),
                namespace = settings.namespace,
                metadata = settings.metadata,
                selector = settings.selector,
                error = settings.error,
                className = settings.className,
                eventNamespace = '.' + namespace,
                moduleNamespace = 'module-' + namespace,
                $module = $(this),
                $form = $module.closest(selector.form),
                $context = (settings.stateContext) ? $(settings.stateContext) : $module,
                ajaxSettings,
                requestSettings,
                url,
                data,
                requestStartTime,
                element = this,
                context = $context[0],
                instance = $module.data(moduleNamespace),
                module;

            module = {
                initialize: function () {
                    if (!methodInvoked)
                        module.bind.events();

                    module.instantiate();
                },
                instantiate: function () {
                    module.verbose('Storing instance of module', module);
                    instance = module;
                    $module.data(moduleNamespace, instance);
                },
                destroy: function () {
                    module.verbose('Destroying previous module for', element);
                    $module.removeData(moduleNamespace).off(eventNamespace);
                },
                bind: {
                    events: function () {
                        let triggerEvent = module.get.event();
                        if (triggerEvent) {
                            module.verbose('Attaching API events to element', triggerEvent);
                            $module.on(triggerEvent + eventNamespace, module.event.trigger);
                        } else if (settings.on == 'now') {
                            module.debug('Querying API endpoint immediately');
                            module.query();
                        }
                    }
                },
                decode: {
                    json: function (response) {
                        if (response !== undefined && typeof response == 'string') {
                            try {
                                response = JSON.parse(response);
                            } catch (e) {
                                // isnt json string
                            }
                        }
                        return response;
                    }
                },
                read: {
                    cachedResponse: function (url) {
                        let response;
                        if (window.Storage === undefined) {
                            module.error(error.noStorage);
                            return;
                        }
                        response = sessionStorage.getItem(url);
                        module.debug('Using cached response', url, response);
                        response = module.decode.json(response);
                        return response;
                    }
                },
                write: {
                    cachedResponse: function (url, response) {
                        if (response && response === '') {
                            module.debug('Response empty, not caching', response);
                            return;
                        }
                        if (window.Storage === undefined) {
                            module.error(error.noStorage);
                            return;
                        }
                        if ($.isPlainObject(response)) {
                            response = JSON.stringify(response);
                        }
                        sessionStorage.setItem(url, response);
                        module.verbose('Storing cached response for url', url, response);
                    }
                },
                query: function () {
                    if (module.is.disabled()) {
                        module.debug('Element is disabled API request aborted');
                        return;
                    }

                    if (module.is.loading()) {
                        if (settings.interruptRequests) {
                            module.debug('Interrupting previous request');
                            module.abort();
                        } else {
                            module.debug('Cancelling request, previous request is still pending');
                            return;
                        }
                    }

                    // pass element metadata to url (value, text)
                    if (settings.defaultData)
                        $.extend(true, settings.urlData, module.get.defaultData());

                    // Add form content
                    if (settings.serializeForm)
                        settings.data = module.add.formData(settings.data);

                    // call beforesend and get any settings changes
                    requestSettings = module.get.settings();

                    // check if before send cancelled request
                    if (requestSettings === false) {
                        module.cancelled = true;
                        module.error(error.beforeSend);
                        return;
                    } else
                        module.cancelled = false;

                    // get url
                    url = module.get.templatedURL();

                    if (!url && !module.is.mocked()) {
                        module.error(error.missingURL);
                        return;
                    }

                    // replace variables
                    url = module.add.urlData(url);
                    // missing url parameters
                    if (!url && !module.is.mocked())
                        return;

                    requestSettings.url = settings.base + url;

                    // look for jQuery ajax parameters in settings
                    ajaxSettings = $.extend(true, {}, settings, {
                        type: settings.method || settings.type,
                        data: data,
                        url: settings.base + url,
                        beforeSend: settings.beforeXHR,
                        success: function () {
                        },
                        failure: function () {
                        },
                        complete: function () {
                        }
                    });

                    module.debug('Querying URL', ajaxSettings.url);
                    module.verbose('Using AJAX settings', ajaxSettings);
                    if (settings.cache === 'local' && module.read.cachedResponse(url)) {
                        module.debug('Response returned from local cache');
                        module.request = module.create.request();
                        module.request.resolveWith(context, [module.read.cachedResponse(url)]);
                        return;
                    }

                    if (!settings.throttle) {
                        module.debug('Sending request', data, ajaxSettings.method);
                        module.send.request();
                    } else {
                        if (!settings.throttleFirstRequest && !module.timer) {
                            module.debug('Sending request', data, ajaxSettings.method);
                            module.send.request();
                            module.timer = setTimeout(function () {
                            }, settings.throttle);
                        } else {
                            module.debug('Throttling request', settings.throttle);
                            clearTimeout(module.timer);
                            module.timer = setTimeout(function () {
                                if (module.timer) {
                                    delete module.timer;
                                }
                                module.debug('Sending throttled request', data, ajaxSettings.method);
                                module.send.request();
                            }, settings.throttle);
                        }
                    }
                },
                should: {
                    removeError: function () {
                        return (settings.hideError === true || (settings.hideError === 'auto' && !module.is.form()));
                    }
                },
                is: {
                    disabled: function () {
                        return ($module.filter(selector.disabled).length > 0);
                    },
                    expectingJSON: function () {
                        return settings.dataType === 'json' || settings.dataType === 'jsonp';
                    },
                    form: function () {
                        return $module.is('form') || $context.is('form');
                    },
                    mocked: function () {
                        return (settings.mockResponse || settings.mockResponseAsync || settings.response || settings.responseAsync);
                    },
                    input: function () {
                        return $module.is('input');
                    },
                    loading: function () {
                        return (module.request)
                            ? (module.request.state() == 'pending')
                            : false
                            ;
                    },
                    abortedRequest: function (xhr) {
                        if (xhr && xhr.readyState !== undefined && xhr.readyState === 0) {
                            module.verbose('XHR request determined to be aborted');
                            return true;
                        } else {
                            module.verbose('XHR request was not aborted');
                            return false;
                        }
                    },
                    validResponse: function (response) {
                        if ((!module.is.expectingJSON()) || !$.isFunction(settings.successTest)) {
                            module.verbose('Response is not JSON, skipping validation', settings.successTest, response);
                            return true;
                        }
                        module.debug('Checking JSON returned success', settings.successTest, response);
                        if (settings.successTest(response)) {
                            module.debug('Response passed success test', response);
                            return true;
                        } else {
                            module.debug('Response failed success test', response);
                            return false;
                        }
                    }
                },
                was: {
                    cancelled: function () {
                        return (module.cancelled || false);
                    },
                    succesful: function () {
                        return (module.request && module.request.state() == 'resolved');
                    },
                    failure: function () {
                        return (module.request && module.request.state() == 'rejected');
                    },
                    complete: function () {
                        return (module.request && (module.request.state() == 'resolved' || module.request.state() == 'rejected'));
                    }
                },
                add: {
                    urlData: function (url, urlData) {
                        var
                            requiredVariables,
                            optionalVariables
                        ;
                        if (url) {
                            requiredVariables = url.match(settings.regExp.required);
                            optionalVariables = url.match(settings.regExp.optional);
                            urlData = urlData || settings.urlData;
                            if (requiredVariables) {
                                module.debug('Looking for required URL variables', requiredVariables);
                                $.each(requiredVariables, function (index, templatedString) {
                                    var
                                        // allow legacy {$var} style
                                        variable = (templatedString.indexOf('$') !== -1)
                                            ? templatedString.substr(2, templatedString.length - 3)
                                            : templatedString.substr(1, templatedString.length - 2),
                                        value = ($.isPlainObject(urlData) && urlData[variable] !== undefined)
                                            ? urlData[variable]
                                            : ($module.data(variable) !== undefined)
                                                ? $module.data(variable)
                                                : ($context.data(variable) !== undefined)
                                                    ? $context.data(variable)
                                                    : urlData[variable]
                                    ;
                                    // remove value
                                    if (value === undefined) {
                                        module.error(error.requiredParameter, variable, url);
                                        url = false;
                                        return false;
                                    } else {
                                        module.verbose('Found required variable', variable, value);
                                        value = (settings.encodeParameters)
                                            ? module.get.urlEncodedValue(value)
                                            : value
                                        ;
                                        url = url.replace(templatedString, value);
                                    }
                                });
                            }
                            if (optionalVariables) {
                                module.debug('Looking for optional URL variables', requiredVariables);
                                $.each(optionalVariables, function (index, templatedString) {
                                    var
                                        // allow legacy {/$var} style
                                        variable = (templatedString.indexOf('$') !== -1)
                                            ? templatedString.substr(3, templatedString.length - 4)
                                            : templatedString.substr(2, templatedString.length - 3),
                                        value = ($.isPlainObject(urlData) && urlData[variable] !== undefined)
                                            ? urlData[variable]
                                            : ($module.data(variable) !== undefined)
                                                ? $module.data(variable)
                                                : ($context.data(variable) !== undefined)
                                                    ? $context.data(variable)
                                                    : urlData[variable]
                                    ;
                                    // optional replacement
                                    if (value !== undefined) {
                                        module.verbose('Optional variable Found', variable, value);
                                        url = url.replace(templatedString, value);
                                    } else {
                                        module.verbose('Optional variable not found', variable);
                                        // remove preceding slash if set
                                        if (url.indexOf('/' + templatedString) !== -1) {
                                            url = url.replace('/' + templatedString, '');
                                        } else {
                                            url = url.replace(templatedString, '');
                                        }
                                    }
                                });
                            }
                        }
                        return url;
                    },
                    formData: function (data) {
                        var
                            canSerialize = ($.fn.serializeObject !== undefined),
                            formData = (canSerialize)
                                ? $form.serializeObject()
                                : $form.serialize(),
                            hasOtherData
                        ;
                        data = data || settings.data;
                        hasOtherData = $.isPlainObject(data);

                        if (hasOtherData) {
                            if (canSerialize) {
                                module.debug('Extending existing data with form data', data, formData);
                                data = $.extend(true, {}, data, formData);
                            } else {
                                module.error(error.missingSerialize);
                                module.debug('Cant extend data. Replacing data with form data', data, formData);
                                data = formData;
                            }
                        } else {
                            module.debug('Adding form data', formData);
                            data = formData;
                        }
                        return data;
                    }
                },
                send: {
                    request: function () {
                        module.set.loading();
                        module.request = module.create.request();
                        if (module.is.mocked()) {
                            module.mockedXHR = module.create.mockedXHR();
                        } else {
                            module.xhr = module.create.xhr();
                        }
                        settings.onRequest.call(context, module.request, module.xhr);
                    }
                },
                event: {
                    trigger: function (event) {
                        module.query();
                        if (event.type == 'submit' || event.type == 'click') {
                            event.preventDefault();
                        }
                    },
                    xhr: {
                        always: function () {
                            // nothing special
                        },
                        done: function (response, textStatus, xhr) {
                            var
                                context = this,
                                elapsedTime = (new Date().getTime() - requestStartTime),
                                timeLeft = (settings.loadingDuration - elapsedTime),
                                translatedResponse = ($.isFunction(settings.onResponse))
                                    ? module.is.expectingJSON()
                                        ? settings.onResponse.call(context, $.extend(true, {}, response))
                                        : settings.onResponse.call(context, response)
                                    : false
                            ;
                            timeLeft = (timeLeft > 0)
                                ? timeLeft
                                : 0
                            ;
                            if (translatedResponse) {
                                module.debug('Modified API response in onResponse callback', settings.onResponse, translatedResponse, response);
                                response = translatedResponse;
                            }
                            if (timeLeft > 0) {
                                module.debug('Response completed early delaying state change by', timeLeft);
                            }
                            setTimeout(function () {
                                if (module.is.validResponse(response)) {
                                    module.request.resolveWith(context, [response, xhr]);
                                } else {
                                    module.request.rejectWith(context, [xhr, 'invalid']);
                                }
                            }, timeLeft);
                        },
                        fail: function (xhr, status, httpMessage) {
                            var
                                context = this,
                                elapsedTime = (new Date().getTime() - requestStartTime),
                                timeLeft = (settings.loadingDuration - elapsedTime)
                            ;
                            timeLeft = (timeLeft > 0)
                                ? timeLeft
                                : 0
                            ;
                            if (timeLeft > 0) {
                                module.debug('Response completed early delaying state change by', timeLeft);
                            }
                            setTimeout(function () {
                                if (module.is.abortedRequest(xhr)) {
                                    module.request.rejectWith(context, [xhr, 'aborted', httpMessage]);
                                } else {
                                    module.request.rejectWith(context, [xhr, 'error', status, httpMessage]);
                                }
                            }, timeLeft);
                        }
                    },
                    request: {
                        done: function (response, xhr) {
                            module.debug('Successful API Response', response);
                            if (settings.cache === 'local' && url) {
                                module.write.cachedResponse(url, response);
                                module.debug('Saving server response locally', module.cache);
                            }
                            settings.onSuccess.call(context, response, $module, xhr);
                        },
                        complete: function (firstParameter, secondParameter) {
                            var
                                xhr,
                                response
                            ;
                            // have to guess callback parameters based on request success
                            if (module.was.succesful()) {
                                response = firstParameter;
                                xhr = secondParameter;
                            } else {
                                xhr = firstParameter;
                                response = module.get.responseFromXHR(xhr);
                            }
                            module.remove.loading();
                            settings.onComplete.call(context, response, $module, xhr);
                        },
                        fail: function (xhr, status, httpMessage) {
                            var
                                // pull response from xhr if available
                                response = module.get.responseFromXHR(xhr),
                                errorMessage = module.get.errorFromRequest(response, status, httpMessage)
                            ;
                            if (status == 'aborted') {
                                module.debug('XHR Aborted (Most likely caused by page navigation or CORS Policy)', status, httpMessage);
                                settings.onAbort.call(context, status, $module, xhr);
                                return true;
                            } else if (status == 'invalid') {
                                module.debug('JSON did not pass success test. A server-side error has most likely occurred', response);
                            } else if (status == 'error') {
                                if (xhr !== undefined) {
                                    module.debug('XHR produced a server error', status, httpMessage);
                                    // make sure we have an error to display to console
                                    if (xhr.status != 200 && httpMessage !== undefined && httpMessage !== '') {
                                        module.error(error.statusMessage + httpMessage, ajaxSettings.url);
                                    }
                                    settings.onError.call(context, errorMessage, $module, xhr);
                                }
                            }

                            if (settings.errorDuration && status !== 'aborted') {
                                module.debug('Adding error state');
                                module.set.error();
                                if (module.should.removeError()) {
                                    setTimeout(module.remove.error, settings.errorDuration);
                                }
                            }
                            module.debug('API Request failed', errorMessage, xhr);
                            settings.onFailure.call(context, response, $module, xhr);
                        }
                    }
                },
                create: {
                    request: function () {
                        // api request promise
                        return $.Deferred()
                            .always(module.event.request.complete)
                            .done(module.event.request.done)
                            .fail(module.event.request.fail)
                            ;
                    },
                    mockedXHR: function () {
                        var
                            // xhr does not simulate these properties of xhr but must return them
                            textStatus = false,
                            status = false,
                            httpMessage = false,
                            responder = settings.mockResponse || settings.response,
                            asyncResponder = settings.mockResponseAsync || settings.responseAsync,
                            asyncCallback,
                            response,
                            mockedXHR
                        ;

                        mockedXHR = $.Deferred()
                            .always(module.event.xhr.complete)
                            .done(module.event.xhr.done)
                            .fail(module.event.xhr.fail)
                        ;

                        if (responder) {
                            if ($.isFunction(responder)) {
                                module.debug('Using specified synchronous callback', responder);
                                response = responder.call(context, requestSettings);
                            } else {
                                module.debug('Using settings specified response', responder);
                                response = responder;
                            }
                            // simulating response
                            mockedXHR.resolveWith(context, [response, textStatus, {responseText: response}]);
                        } else if ($.isFunction(asyncResponder)) {
                            asyncCallback = function (response) {
                                module.debug('Async callback returned response', response);

                                if (response) {
                                    mockedXHR.resolveWith(context, [response, textStatus, {responseText: response}]);
                                } else {
                                    mockedXHR.rejectWith(context, [{responseText: response}, status, httpMessage]);
                                }
                            };
                            module.debug('Using specified async response callback', asyncResponder);
                            asyncResponder.call(context, requestSettings, asyncCallback);
                        }
                        return mockedXHR;
                    },
                    xhr: function () {
                        var
                            xhr
                        ;
                        // ajax request promise
                        xhr = $.ajax(ajaxSettings)
                            .always(module.event.xhr.always)
                            .done(module.event.xhr.done)
                            .fail(module.event.xhr.fail)
                        ;
                        module.verbose('Created server request', xhr, ajaxSettings);
                        return xhr;
                    }
                },
                set: {
                    error: function () {
                        module.verbose('Adding error state to element', $context);
                        $context.addClass(className.error);
                    },
                    loading: function () {
                        module.verbose('Adding loading state to element', $context);
                        $context.addClass(className.loading);
                        requestStartTime = new Date().getTime();
                    }
                },
                remove: {
                    error: function () {
                        module.verbose('Removing error state from element', $context);
                        $context.removeClass(className.error);
                    },
                    loading: function () {
                        module.verbose('Removing loading state from element', $context);
                        $context.removeClass(className.loading);
                    }
                },
                get: {
                    responseFromXHR: function (xhr) {
                        return $.isPlainObject(xhr)
                            ? (module.is.expectingJSON())
                                ? module.decode.json(xhr.responseText)
                                : xhr.responseText
                            : false
                            ;
                    },
                    errorFromRequest: function (response, status, httpMessage) {
                        return ($.isPlainObject(response) && response.error !== undefined)
                            ? response.error // use json error message
                            : (settings.error[status] !== undefined) // use server error message
                                ? settings.error[status]
                                : httpMessage
                            ;
                    },
                    request: function () {
                        return module.request || false;
                    },
                    xhr: function () {
                        return module.xhr || false;
                    },
                    settings: function () {
                        var
                            runSettings
                        ;
                        runSettings = settings.beforeSend.call(context, settings);
                        if (runSettings) {
                            if (runSettings.success !== undefined) {
                                module.debug('Legacy success callback detected', runSettings);
                                module.error(error.legacyParameters, runSettings.success);
                                runSettings.onSuccess = runSettings.success;
                            }
                            if (runSettings.failure !== undefined) {
                                module.debug('Legacy failure callback detected', runSettings);
                                module.error(error.legacyParameters, runSettings.failure);
                                runSettings.onFailure = runSettings.failure;
                            }
                            if (runSettings.complete !== undefined) {
                                module.debug('Legacy complete callback detected', runSettings);
                                module.error(error.legacyParameters, runSettings.complete);
                                runSettings.onComplete = runSettings.complete;
                            }
                        }
                        if (runSettings === undefined) {
                            module.error(error.noReturnedValue);
                        }
                        if (runSettings === false) {
                            return runSettings;
                        }
                        return (runSettings !== undefined)
                            ? $.extend(true, {}, runSettings)
                            : $.extend(true, {}, settings)
                            ;
                    },
                    urlEncodedValue: function (value) {
                        var
                            decodedValue = window.decodeURIComponent(value),
                            encodedValue = window.encodeURIComponent(value),
                            alreadyEncoded = (decodedValue !== value)
                        ;
                        if (alreadyEncoded) {
                            module.debug('URL value is already encoded, avoiding double encoding', value);
                            return value;
                        }
                        module.verbose('Encoding value using encodeURIComponent', value, encodedValue);
                        return encodedValue;
                    },
                    defaultData: function () {
                        var
                            data = {}
                        ;
                        if (!$.isWindow(element)) {
                            if (module.is.input()) {
                                data.value = $module.val();
                            } else if (module.is.form()) {

                            } else {
                                data.text = $module.text();
                            }
                        }
                        return data;
                    },
                    event: function () {
                        if ($.isWindow(element) || settings.on == 'now') {
                            module.debug('API called without element, no events attached');
                            return false;
                        } else if (settings.on == 'auto') {
                            if ($module.is('input')) {
                                return (element.oninput !== undefined)
                                    ? 'input'
                                    : (element.onpropertychange !== undefined)
                                        ? 'propertychange'
                                        : 'keyup'
                                    ;
                            } else if ($module.is('form')) {
                                return 'submit';
                            } else {
                                return 'click';
                            }
                        } else {
                            return settings.on;
                        }
                    },
                    templatedURL: function (action) {
                        action = action || $module.data(metadata.action) || settings.action || false;
                        url = $module.data(metadata.url) || settings.url || false;
                        if (url) {
                            module.debug('Using specified url', url);
                            return url;
                        }
                        if (action) {
                            module.debug('Looking up url for action', action, settings.api);
                            if (settings.api[action] === undefined && !module.is.mocked()) {
                                module.error(error.missingAction, settings.action, settings.api);
                                return;
                            }
                            url = settings.api[action];
                        } else if (module.is.form()) {
                            url = $module.attr('action') || $context.attr('action') || false;
                            module.debug('No url or action specified, defaulting to form action', url);
                        }
                        return url;
                    }
                },
                abort: function () {
                    var
                        xhr = module.get.xhr()
                    ;
                    if (xhr && xhr.state() !== 'resolved') {
                        module.debug('Cancelling API request');
                        xhr.abort();
                    }
                },
                reset: function () {
                    module.remove.error();
                    module.remove.loading();
                },
                setting: function (name, value) {
                    module.debug('Changing setting', name, value);
                    if ($.isPlainObject(name)) {
                        $.extend(true, settings, name);
                    } else if (value !== undefined) {
                        if ($.isPlainObject(settings[name])) {
                            $.extend(true, settings[name], value);
                        } else {
                            settings[name] = value;
                        }
                    } else {
                        return settings[name];
                    }
                },
                internal: function (name, value) {
                    if ($.isPlainObject(name)) {
                        $.extend(true, module, name);
                    } else if (value !== undefined) {
                        module[name] = value;
                    } else {
                        return module[name];
                    }
                },
                debug: function () {
                    if (!settings.silent && settings.debug) {
                        if (settings.performance) {
                            module.performance.log(arguments);
                        } else {
                            module.debug = Function.prototype.bind.call(console.info, console, settings.name + ':');
                            module.debug.apply(console, arguments);
                        }
                    }
                },
                verbose: function () {
                    if (!settings.silent && settings.verbose && settings.debug) {
                        if (settings.performance) {
                            module.performance.log(arguments);
                        } else {
                            module.verbose = Function.prototype.bind.call(console.info, console, settings.name + ':');
                            module.verbose.apply(console, arguments);
                        }
                    }
                },
                error: function () {
                    if (!settings.silent) {
                        module.error = Function.prototype.bind.call(console.error, console, settings.name + ':');
                        module.error.apply(console, arguments);
                    }
                },
                performance: {
                    log: function (message) {
                        var
                            currentTime,
                            executionTime,
                            previousTime
                        ;
                        if (settings.performance) {
                            currentTime = new Date().getTime();
                            previousTime = time || currentTime;
                            executionTime = currentTime - previousTime;
                            time = currentTime;
                            performance.push({
                                'Name': message[0],
                                'Arguments': [].slice.call(message, 1) || '',
                                //'Element'        : element,
                                'Execution Time': executionTime
                            });
                        }
                        clearTimeout(module.performance.timer);
                        module.performance.timer = setTimeout(module.performance.display, 500);
                    },
                    display: function () {
                        var
                            title = settings.name + ':',
                            totalTime = 0
                        ;
                        time = false;
                        clearTimeout(module.performance.timer);
                        $.each(performance, function (index, data) {
                            totalTime += data['Execution Time'];
                        });
                        title += ' ' + totalTime + 'ms';
                        if (moduleSelector) {
                            title += ' \'' + moduleSelector + '\'';
                        }
                        if ((console.group !== undefined || console.table !== undefined) && performance.length > 0) {
                            console.groupCollapsed(title);
                            if (console.table) {
                                console.table(performance);
                            } else {
                                $.each(performance, function (index, data) {
                                    console.log(data['Name'] + ': ' + data['Execution Time'] + 'ms');
                                });
                            }
                            console.groupEnd();
                        }
                        performance = [];
                    }
                },
                invoke: function (query, passedArguments, context) {
                    let object = instance,
                        maxDepth,
                        found,
                        response;

                    passedArguments = passedArguments || queryArguments;
                    context = element || context;
                    if (typeof query == 'string' && object !== undefined) {
                        query = query.split(/[\. ]/);
                        maxDepth = query.length - 1;
                        $.each(query, function (depth, value) {
                            let camelCaseValue = (depth != maxDepth) ? value + query[depth + 1].charAt(0).toUpperCase() + query[depth + 1].slice(1) : query;
                            if ($.isPlainObject(object[camelCaseValue]) && (depth != maxDepth))
                                object = object[camelCaseValue];
                            else if (object[camelCaseValue] !== undefined) {
                                found = object[camelCaseValue];
                                return false;
                            } else if ($.isPlainObject(object[value]) && (depth != maxDepth))
                                object = object[value];
                            else if (object[value] !== undefined) {
                                found = object[value];
                                return false;
                            } else {
                                module.error(error.method, query);
                                return false;
                            }
                        });
                    }

                    if ($.isFunction(found))
                        response = found.apply(context, passedArguments);
                    else if (found !== undefined)
                        response = found;

                    if ($.isArray(returnedValue))
                        returnedValue.push(response);
                    else if (returnedValue !== undefined)
                        returnedValue = [returnedValue, response];
                    else if (response !== undefined)
                        returnedValue = response;
                    return found;
                }
            };

            if (methodInvoked) {

                if (instance === undefined)
                    module.initialize();

                module.invoke(query);
            } else {

                if (instance !== undefined)
                    instance.invoke('destroy');

                module.initialize();
            }
        });

        return (returnedValue !== undefined) ? returnedValue : this;
    };

    $.api.settings = {

        name: 'API',
        namespace: 'api',

        debug: false,
        verbose: false,
        performance: true,

        // object containing all templates endpoints
        api: {},

        // whether to cache responses
        cache: true,

        // whether new requests should abort previous requests
        interruptRequests: true,

        // event binding
        on: 'auto',

        // context for applying state classes
        stateContext: false,

        // duration for loading state
        loadingDuration: 0,

        // whether to hide errors after a period of time
        hideError: 'auto',

        // duration for error state
        errorDuration: 2000,

        // whether parameters should be encoded with encodeURIComponent
        encodeParameters: true,

        // API action to use
        action: false,

        // templated URL to use
        url: false,

        // base URL to apply to all endpoints
        base: '',

        // data that will
        urlData: {},

        // whether to add default data to url data
        defaultData: true,

        // whether to serialize closest form
        serializeForm: false,

        // how long to wait before request should occur
        throttle: 0,

        // whether to throttle first request or only repeated
        throttleFirstRequest: true,

        // standard ajax settings
        method: 'get',
        data: {},
        dataType: 'json',

        // mock response
        mockResponse: false,
        mockResponseAsync: false,

        // aliases for mock
        response: false,
        responseAsync: false,

        // callbacks before request
        beforeSend: function (settings) {
            return settings;
        },
        beforeXHR: function (xhr) {
        },
        onRequest: function (promise, xhr) {
        },

        // after request
        onResponse: false, // function(response) { },

        // response was successful, if JSON passed validation
        onSuccess: function (response, $module) {
        },

        // request finished without aborting
        onComplete: function (response, $module) {
        },

        // failed JSON success test
        onFailure: function (response, $module) {
        },

        // server error
        onError: function (errorMessage, $module) {
        },

        // request aborted
        onAbort: function (errorMessage, $module) {
        },

        successTest: false,

        // errors
        error: {
            beforeSend: 'The before send function has aborted the request',
            error: 'There was an error with your request',
            exitConditions: 'API Request Aborted. Exit conditions met',
            JSONParse: 'JSON could not be parsed during error handling',
            legacyParameters: 'You are using legacy API success callback names',
            method: 'The method you called is not defined',
            missingAction: 'API action used but no url was defined',
            missingSerialize: 'jquery-serialize-object is required to add form data to an existing data object',
            missingURL: 'No URL specified for api event',
            noReturnedValue: 'The beforeSend callback must return a settings object, beforeSend ignored.',
            noStorage: 'Caching responses locally requires session storage',
            parseError: 'There was an error parsing your request',
            requiredParameter: 'Missing a required URL parameter: ',
            statusMessage: 'Server gave an error: ',
            timeout: 'Your request timed out'
        },

        regExp: {
            required: /\{\$*[A-z0-9]+\}/g,
            optional: /\{\/\$*[A-z0-9]+\}/g,
        },

        className: {
            loading: 'compare-loading',
            error: 'error'
        },

        selector: {
            disabled: '.disabled',
            form: 'form'
        },

        metadata: {
            action: 'action',
            url: 'url'
        }
    };
})(jQuery, window, document);
