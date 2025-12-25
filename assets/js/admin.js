/**
 * AI Content Helper Admin JavaScript
 */

(function($) {
    'use strict';

    /**
     * Initialize when DOM is ready
     */
    $(document).ready(function() {
        initAPITesting();
        initContentActions();
    });

    /**
     * Initialize API testing functionality
     */
    function initAPITesting() {
        // Test OpenAI API connection
        $('#test-openai-api').on('click', function(e) {
            e.preventDefault();
            const apiKey = $('input[name="ai_content_helper_settings[openai_api_key]"]').val();
            testAPIConnection('openai', apiKey, $(this));
        });

        // Test Claude API connection
        $('#test-claude-api').on('click', function(e) {
            e.preventDefault();
            const apiKey = $('input[name="ai_content_helper_settings[claude_api_key]"]').val();
            testAPIConnection('claude', apiKey, $(this));
        });
    }

    /**
     * Test API connection
     */
    function testAPIConnection(provider, apiKey, button) {
        if (!apiKey) {
            showNotice('error', aiContentHelper.strings.error + ' Please enter an API key first.');
            return;
        }

        const originalText = button.text();
        button.prop('disabled', true).text(aiContentHelper.strings.processing);

        $.ajax({
            url: aiContentHelper.ajax_url,
            type: 'POST',
            data: {
                action: 'ai_content_helper_test_api',
                nonce: aiContentHelper.nonce,
                provider: provider,
                api_key: apiKey
            },
            success: function(response) {
                if (response.success) {
                    showNotice('success', response.data.message);
                } else {
                    showNotice('error', response.data.message || aiContentHelper.strings.error);
                }
            },
            error: function() {
                showNotice('error', aiContentHelper.strings.error);
            },
            complete: function() {
                button.prop('disabled', false).text(originalText);
            }
        });
    }

    /**
     * Initialize content action handlers
     */
    function initContentActions() {
        // Content suggestion handler
        $('.ai-suggest-content').on('click', function(e) {
            e.preventDefault();
            performAIAction('suggest', $(this));
        });

        // Content rewrite handler
        $('.ai-rewrite-content').on('click', function(e) {
            e.preventDefault();
            performAIAction('rewrite', $(this));
        });

        // SEO optimization handler
        $('.ai-optimize-seo').on('click', function(e) {
            e.preventDefault();
            performAIAction('seo', $(this));
        });
    }

    /**
     * Perform AI action
     */
    function performAIAction(action, button) {
        const originalText = button.text();
        button.prop('disabled', true).text(aiContentHelper.strings.processing);

        // Get content from editor (WordPress classic or Gutenberg)
        const content = getEditorContent();

        if (!content && action !== 'suggest') {
            showNotice('error', 'Please add some content first.');
            button.prop('disabled', false).text(originalText);
            return;
        }

        $.ajax({
            url: aiContentHelper.ajax_url,
            type: 'POST',
            data: {
                action: 'ai_content_helper_' + action,
                nonce: aiContentHelper.nonce,
                content: content,
                post_id: $('#post_ID').val() || 0
            },
            success: function(response) {
                if (response.success) {
                    handleAIResponse(action, response.data);
                    showNotice('success', aiContentHelper.strings.success);
                } else {
                    showNotice('error', response.data.message || aiContentHelper.strings.error);
                }
            },
            error: function() {
                showNotice('error', aiContentHelper.strings.error);
            },
            complete: function() {
                button.prop('disabled', false).text(originalText);
            }
        });
    }

    /**
     * Get content from editor
     */
    function getEditorContent() {
        // Try to get Gutenberg content first
        if (wp.data && wp.data.select('core/editor')) {
            const blocks = wp.data.select('core/editor').getBlocks();
            return blocks.map(block => block.attributes.content || '').join('\n\n');
        }
        
        // Fall back to Classic Editor
        if (typeof tinyMCE !== 'undefined' && tinyMCE.activeEditor) {
            return tinyMCE.activeEditor.getContent();
        }
        
        // Fall back to textarea
        return $('#content').val();
    }

    /**
     * Handle AI response
     */
    function handleAIResponse(action, data) {
        switch(action) {
            case 'suggest':
                displaySuggestions(data.suggestions);
                break;
            case 'rewrite':
                if (confirm('Replace current content with the rewritten version?')) {
                    setEditorContent(data.content);
                } else {
                    displayRewritePreview(data.content);
                }
                break;
            case 'seo':
                displaySEOResults(data.seo_data);
                break;
        }
    }

    /**
     * Set editor content
     */
    function setEditorContent(content) {
        // Try Gutenberg first
        if (wp.data && wp.data.dispatch('core/editor')) {
            // This is simplified - actual implementation would need to handle blocks properly
            wp.data.dispatch('core/editor').editPost({ content: content });
            return;
        }
        
        // Classic Editor
        if (typeof tinyMCE !== 'undefined' && tinyMCE.activeEditor) {
            tinyMCE.activeEditor.setContent(content);
            return;
        }
        
        // Textarea
        $('#content').val(content);
    }

    /**
     * Display suggestions
     */
    function displaySuggestions(suggestions) {
        // This would open a modal or panel with suggestions
        console.log('Suggestions:', suggestions);
        // TODO: Implement suggestion display UI
    }

    /**
     * Display rewrite preview
     */
    function displayRewritePreview(content) {
        // This would open a modal with preview
        console.log('Rewritten content:', content);
        // TODO: Implement preview modal
    }

    /**
     * Display SEO results
     */
    function displaySEOResults(seoData) {
        // This would display SEO analysis
        console.log('SEO Data:', seoData);
        // TODO: Implement SEO results display
    }

    /**
     * Show admin notice
     */
    function showNotice(type, message) {
        const noticeClass = type === 'success' ? 'notice-success' : 'notice-error';
        const notice = $('<div>')
            .addClass('notice ' + noticeClass + ' is-dismissible')
            .html('<p>' + message + '</p>');
        
        $('.wrap h1').first().after(notice);
        
        // Auto-dismiss after 5 seconds
        setTimeout(function() {
            notice.fadeOut(function() {
                $(this).remove();
            });
        }, 5000);
    }

})(jQuery);
