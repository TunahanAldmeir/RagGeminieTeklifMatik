# LlamaParse Setup Instructions

Follow these steps to complete the LlamaParse integration:

## 1. Get Your API Key

1. Visit [https://cloud.llamaindex.ai](https://cloud.llamaindex.ai)
2. Sign up or log in
3. Navigate to API Keys section
4. Create a new API key
5. Copy the key

## 2. Configure Environment

Add the API key to your `.env` file:

```bash
LLAMA_CLOUD_API_KEY=llx-your-api-key-here
```

## 3. Run Database Migration

```bash
docker exec sail-bidflow-1 php artisan migrate
```

This adds the `metadata` column to the `knowledge_document_chunks` table.

## 4. Test the Integration

### Option A: Upload a New Document

1. Log in to Filament admin panel
2. Go to Knowledge Documents
3. Upload a new PDF file
4. Monitor the queue worker logs:
   ```bash
   docker logs -f sail-bidflow-1
   ```
5. Check that the document status becomes "completed"

### Option B: Re-process Existing Documents

If you want to re-process existing documents with the new parser:

```bash
# Clear existing chunks
docker exec sail-bidflow-1 php artisan tinker
>>> use App\Models\KnowledgeDocument;
>>> KnowledgeDocument::each(function($doc) {
>>>   $doc->chunks()->delete();
>>>   $doc->update(['status' => 'pending']);
>>>   \App\Jobs\ProcessDocumentJob::dispatch($doc);
>>> });
```

## 5. Verify the Results

Check that chunks have metadata:

```bash
docker exec sail-bidflow-1 php artisan tinker
>>> $chunk = \App\Models\KnowledgeDocumentChunk::with('document')->first();
>>> dump($chunk->metadata); # Should show JSON with parser, page info, etc.
```

## Troubleshooting

### API Key Not Working
- Make sure `.env` file is updated
- Restart the application: `docker compose restart`
- Check logs: `docker exec sail-bidflow-1 tail -f storage/logs/laravel.log`

### Fallback to smalot/pdfparser
If LlamaParse is not configured or fails, the system automatically falls back to `smalot/pdfparser`. You'll see this in the logs:
```
DocumentParser: Using smalot/pdfparser (fallback)
```

### Rate Limits
- Free tier: 1000 pages/day
- Each page counts toward your quota
- Monitor usage at https://cloud.llamaindex.ai

## Benefits You'll See

✅ **Better Text Extraction**: Tables, multi-column layouts, complex PDFs  
✅ **Structured Output**: Markdown formatting with preserved structure  
✅ **Page-Level Metadata**: Know which page each chunk came from  
✅ **Improved RAG Quality**: Better retrieval accuracy with structured chunks  
✅ **OCR Support**: Can handle scanned PDFs (when enabled)
