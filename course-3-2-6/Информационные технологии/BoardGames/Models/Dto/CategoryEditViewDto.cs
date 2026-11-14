using System.ComponentModel.DataAnnotations;

namespace BoardGames.Models.Dto;

public class CategoryEditViewDto
{
    public int Id { get; set; }

    [Required(ErrorMessage = "Укажите название категории")]
    [StringLength(50, ErrorMessage = "Название должно содержать не более 50 символов")]
    public string Name { get; set; } = "";
}
