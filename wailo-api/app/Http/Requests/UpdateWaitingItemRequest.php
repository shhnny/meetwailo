<?php

namespace App\Http\Requests;

/**
 * Editing an item sends the whole form again (same rules as creating).
 * Status is NOT editable here; use POST /waiting-items/{id}/status so history is logged.
 */
class UpdateWaitingItemRequest extends StoreWaitingItemRequest
{
}
