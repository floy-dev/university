namespace BoardGames.Models.Dto;

public class GamePreviewViewDto
{
    public int Id { get; init; }
    public string Title { get; init; } = "";
    public string Category { get; init; } = "";
    public string Description { get; init; } = "";
    public string ImageUrl { get; init; } = "";
    public int? MinPlayers { get; init; }
    public int? MaxPlayers { get; init; }
    public int? MinMinutes { get; init; }
    public int? MaxMinutes { get; init; }
}
