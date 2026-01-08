<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ChatMessage;
use App\Events\NewChatMessage;
use Illuminate\Support\Facades\Auth;

/**
 * @OA\Tag(
 *     name="Chat",
 *     description="Real-time Chat endpoints"
 * )
 */
class ApiChatController extends Controller
{
  /**
   * @OA\Post(
   *      path="/api/chat/messages",
   *      operationId="sendMessage",
   *      tags={"Chat"},
   *      summary="Send a chat message",
   *      security={{"bearerAuth":{}}},
   *      @OA\RequestBody(
   *          required=true,
   *          @OA\JsonContent(
   *              required={"receiver_id", "message"},
   *              @OA\Property(property="receiver_id", type="integer"),
   *              @OA\Property(property="booking_id", type="integer", nullable=true),
   *              @OA\Property(property="message", type="string")
   *          )
   *      ),
   *      @OA\Response(
   *          response=201,
   *          description="Message sent",
   *          @OA\JsonContent(ref="#/components/schemas/ChatMessage")
   *      )
   * )
   */
  public function sendMessage(Request $request)
  {
    $request->validate([
      'receiver_id' => 'required|exists:users,id',
      'message' => 'required|string',
      'booking_id' => 'nullable|exists:bookings,id'
    ]);

    $message = ChatMessage::create([
      'sender_id' => Auth::id(),
      'receiver_id' => $request->receiver_id,
      'booking_id' => $request->booking_id,
      'message' => $request->message
    ]);

    broadcast(new NewChatMessage($message))->toOthers();

    return response()->json([
      'success' => true,
      'data' => $message
    ], 201);
  }

  /**
   * @OA\Get(
   *      path="/api/chat/conversations",
   *      operationId="getConversations",
   *      tags={"Chat"},
   *      summary="Get recent conversations",
   *      security={{"bearerAuth":{}}},
   *      @OA\Response(
   *          response=200,
   *          description="List of conversations"
   *      )
   * )
   */
  public function getConversations(Request $request)
  {
    $userId = Auth::id();

    // Simple logic: get last message per contact
    // Optimized query can be complex, doing simple fetching for now
    $messages = ChatMessage::where('sender_id', $userId)
      ->orWhere('receiver_id', $userId)
      ->with(['sender', 'receiver'])
      ->latest()
      ->get()
      ->unique(function ($item) use ($userId) {
        return $item->sender_id === $userId ? $item->receiver_id : $item->sender_id;
      })
      ->values();

    return response()->json(['data' => $messages]);
  }

  /**
   * @OA\Get(
   *      path="/api/chat/messages/{userId}",
   *      operationId="getMessages",
   *      tags={"Chat"},
   *      summary="Get messages with a specific user",
   *      security={{"bearerAuth":{}}},
   *      @OA\Response(
   *          response=200,
   *          description="List of messages"
   *      )
   * )
   */
  public function getMessages(Request $request, $userId)
  {
    $authId = Auth::id();

    $messages = ChatMessage::where(function ($q) use ($authId, $userId) {
      $q->where('sender_id', $authId)->where('receiver_id', $userId);
    })->orWhere(function ($q) use ($authId, $userId) {
      $q->where('sender_id', $userId)->where('receiver_id', $authId);
    })
      ->orderBy('created_at', 'asc')
      ->get();

    return response()->json(['data' => $messages]);
  }
}
